# Sistema de Comentarios (HTML + CSS + JS + PHP)

Práctica: recepción, almacenamiento y publicación de comentarios usando Bootstrap (frontend) y PHP (backend), con almacenamiento en un archivo JSON.

## Estructura del proyecto

```
comentarios/
├── index.php                 # Plantilla principal (Bootstrap) + zona de comentarios
├── guardar_comentario.php    # Recibe el POST y guarda el comentario
├── obtener_comentarios.php   # Devuelve los comentarios almacenados en JSON
├── css/
│   └── style.css             # Estilos personalizados
├── js/
│   └── script.js             # AJAX (fetch) + renderizado dinámico
└── data/
    └── comentarios.json      # "Base de datos" en archivo JSON
```

## Cómo publicarlo en CodeSandbox

1. Entra a https://codesandbox.io e inicia sesión.
2. Crea un sandbox nuevo → busca la plantilla **"PHP"** (o "PHP Server") en el buscador de templates.
3. Borra los archivos de ejemplo que trae la plantilla y sube/crea estos mismos archivos y carpetas, respetando la estructura de arriba (puedes arrastrar la carpeta `comentarios` completa o copiar el contenido de cada archivo).
4. Verifica que el archivo de entrada (`index.php`) quede en la raíz que CodeSandbox usa como servidor (según la plantilla puede ser `/` o `/public`).
5. Asegúrate de que la carpeta `data/` tenga permisos de escritura (en la mayoría de plantillas PHP de CodeSandbox esto funciona por defecto).
6. Da clic en el botón para compartir/"Open in New Window" o "Preview" y copia el link público que te da CodeSandbox.
7. Prueba el formulario en ese link público: envía un comentario y verifica que aparezca en la lista.
8. Cada integrante del equipo debe entrar al link público y dejar su propio comentario como prueba.
9. Copia el link final y entrégalo en la plataforma de formación.

## División sugerida del trabajo en equipo

| Rol | Tarea | Archivo(s) |
|---|---|---|
| Apariencia (UI/Bootstrap) | Maquetar la plantilla, ajustar estilos | `index.php`, `css/style.css` |
| Frontend (JS) | Validación, AJAX, render dinámico | `js/script.js` |
| Backend (PHP) | Recepción y almacenamiento de datos | `guardar_comentario.php`, `obtener_comentarios.php` |
| Publicación | Subir y configurar el proyecto en CodeSandbox | Todo el proyecto |
| Pruebas | Probar el sistema en el link público y dejar comentario | — |

## Notas técnicas

- Los comentarios se guardan en `data/comentarios.json` como un arreglo de objetos `{id, nombre, correo, mensaje, fecha}`.
- El backend valida y sanitiza los datos (nombre, correo, mensaje) antes de guardarlos, y usa bloqueo de archivo (`flock`) para evitar condiciones de carrera si varias personas comentan al mismo tiempo.
- El frontend usa `fetch()` para enviar el formulario sin recargar la página y para cargar los comentarios existentes al abrir la página.
- Si prefieren usar una base de datos (MySQL) en lugar de JSON, basta con reemplazar la lógica interna de `guardar_comentario.php` y `obtener_comentarios.php` por consultas SQL; el frontend no necesita cambios.
