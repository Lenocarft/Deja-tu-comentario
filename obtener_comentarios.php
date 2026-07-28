<?php
// obtener_comentarios.php
// Devuelve en JSON todos los comentarios almacenados

header('Content-Type: application/json; charset=utf-8');

$archivoDatos = __DIR__ . '/data/comentarios.json';

if (!file_exists($archivoDatos)) {
    echo json_encode(['exito' => true, 'comentarios' => []]);
    exit;
}

$contenido = file_get_contents($archivoDatos);
$comentarios = json_decode($contenido, true);

if (!is_array($comentarios)) {
    $comentarios = [];
}

echo json_encode(['exito' => true, 'comentarios' => $comentarios]);
