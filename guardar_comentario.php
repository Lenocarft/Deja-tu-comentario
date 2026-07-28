<?php
// guardar_comentario.php
// Recibe, valida y almacena comentarios en formato JSON.

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function responder($codigo, $datos)
{
    http_response_code($codigo);
    echo json_encode(
        $datos,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

// Solo aceptar solicitudes POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');

    responder(405, [
        'exito' => false,
        'mensaje' => 'Método no permitido.'
    ]);
}

// Recibir y limpiar espacios.
$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

$errores = [];

// Validaciones del servidor.
if ($nombre === '') {
    $errores[] = 'El nombre es obligatorio.';
} elseif (mb_strlen($nombre) > 60) {
    $errores[] = 'El nombre no puede superar los 60 caracteres.';
}

if ($correo === '') {
    $errores[] = 'El correo electrónico es obligatorio.';
} elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores[] = 'El correo electrónico no es válido.';
} elseif (mb_strlen($correo) > 100) {
    $errores[] = 'El correo no puede superar los 100 caracteres.';
}

if ($mensaje === '') {
    $errores[] = 'El comentario es obligatorio.';
} elseif (mb_strlen($mensaje) > 500) {
    $errores[] = 'El comentario no puede superar los 500 caracteres.';
}

if (!empty($errores)) {
    responder(422, [
        'exito' => false,
        'mensaje' => implode(' ', $errores)
    ]);
}

$carpetaDatos = __DIR__ . '/data';
$archivoDatos = $carpetaDatos . '/comentarios.json';

// Crear la carpeta si no existe.
if (!is_dir($carpetaDatos)) {
    if (!mkdir($carpetaDatos, 0775, true)) {
        responder(500, [
            'exito' => false,
            'mensaje' => 'No se pudo crear la carpeta de almacenamiento.'
        ]);
    }
}

// Abrir o crear el archivo.
$archivo = fopen($archivoDatos, 'c+');

if ($archivo === false) {
    responder(500, [
        'exito' => false,
        'mensaje' => 'No se pudo abrir el archivo de comentarios.'
    ]);
}

// Bloquear antes de leer para evitar pérdida de datos.
if (!flock($archivo, LOCK_EX)) {
    fclose($archivo);

    responder(500, [
        'exito' => false,
        'mensaje' => 'No se pudo bloquear el archivo de comentarios.'
    ]);
}

rewind($archivo);
$contenido = stream_get_contents($archivo);

$comentarios = json_decode($contenido ?: '[]', true);

if (!is_array($comentarios)) {
    $comentarios = [];
}

// Se guarda el texto original.
// JavaScript se encargará de escaparlo al mostrarlo.
$nuevoComentario = [
    'id' => uniqid('c_', true),
    'nombre' => $nombre,
    'correo' => $correo,
    'mensaje' => $mensaje,
    'fecha' => gmdate('c')
];

// Colocar el nuevo comentario primero.
array_unshift($comentarios, $nuevoComentario);

$json = json_encode(
    $comentarios,
    JSON_PRETTY_PRINT |
    JSON_UNESCAPED_UNICODE |
    JSON_UNESCAPED_SLASHES
);

if ($json === false) {
    flock($archivo, LOCK_UN);
    fclose($archivo);

    responder(500, [
        'exito' => false,
        'mensaje' => 'No se pudieron procesar los comentarios.'
    ]);
}

// Borrar el contenido anterior y escribir el actualizado.
ftruncate($archivo, 0);
rewind($archivo);

$resultado = fwrite($archivo, $json);
fflush($archivo);
flock($archivo, LOCK_UN);
fclose($archivo);

if ($resultado === false) {
    responder(500, [
        'exito' => false,
        'mensaje' => 'No se pudo guardar el comentario.'
    ]);
}

responder(201, [
    'exito' => true,
    'mensaje' => 'Comentario publicado correctamente.',
    'comentario' => $nuevoComentario
]);