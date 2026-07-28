// script.js
// Maneja el envío del formulario (AJAX) y la carga/render de comentarios

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formComentario');
    const mensajeInput = document.getElementById('mensaje');
    const contador = document.getElementById('contador');
    const btnEnviar = document.getElementById('btnEnviar');
    const alertaMensaje = document.getElementById('alertaMensaje');
    const contenedorComentarios = document.getElementById('contenedorComentarios');
    const spinnerCarga = document.getElementById('spinnerCarga');
    const sinComentarios = document.getElementById('sinComentarios');
    const totalComentarios = document.getElementById('totalComentarios');

    const LIMITE_MENSAJE = 500;

    // ---- Contador de caracteres ----
    mensajeInput.addEventListener('input', () => {
        const restantes = LIMITE_MENSAJE - mensajeInput.value.length;
        contador.textContent = restantes;
        contador.classList.toggle('text-danger', restantes < 20);
    });

    // ---- Escapar texto para evitar inyección al insertar en el DOM ----
    function escaparHtml(texto) {
        const div = document.createElement('div');
        div.textContent = texto;
        return div.innerHTML;
    }

    // ---- Generar iniciales para el avatar ----
    function obtenerIniciales(nombre) {
        return nombre
            .trim()
            .split(/\s+/)
            .slice(0, 2)
            .map(p => p.charAt(0).toUpperCase())
            .join('');
    }

    // ---- Formatear fecha ----
    function formatearFecha(fechaStr) {
        const fecha = new Date(fechaStr.replace(' ', 'T'));
        if (isNaN(fecha)) return fechaStr;
        return fecha.toLocaleString('es-DO', {
            day: '2-digit', month: 'short', year: 'numeric',
            hour: '2-digit', minute: '2-digit'
        });
    }

    // ---- Renderizar un comentario ----
    function crearTarjetaComentario(c) {
        const col = document.createElement('div');
        col.className = 'col-md-6';
        col.innerHTML = `
            <div class="comentario-card">
                <div class="d-flex align-items-start gap-3">
                    <div class="avatar-circulo">${escaparHtml(obtenerIniciales(c.nombre))}</div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">${escaparHtml(c.nombre)}</h6>
                            <span class="comentario-fecha">${formatearFecha(c.fecha)}</span>
                        </div>
                        <p class="comentario-texto mb-0 mt-2">${escaparHtml(c.mensaje)}</p>
                    </div>
                </div>
            </div>
        `;
        return col;
    }

    // ---- Mostrar alerta ----
    function mostrarAlerta(tipo, texto) {
        alertaMensaje.innerHTML = `
            <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
                ${escaparHtml(texto)}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
    }

    // ---- Cargar comentarios desde el servidor ----
    async function cargarComentarios() {
        spinnerCarga.classList.remove('d-none');
        contenedorComentarios.innerHTML = '';
        sinComentarios.classList.add('d-none');

        try {
            const respuesta = await fetch('obtener_comentarios.php');
            const datos = await respuesta.json();

            if (datos.exito && Array.isArray(datos.comentarios)) {
                totalComentarios.textContent = datos.comentarios.length;

                if (datos.comentarios.length === 0) {
                    sinComentarios.classList.remove('d-none');
                } else {
                    datos.comentarios.forEach(c => {
                        contenedorComentarios.appendChild(crearTarjetaComentario(c));
                    });
                }
            }
        } catch (error) {
            mostrarAlerta('danger', 'No se pudieron cargar los comentarios. Intenta de nuevo más tarde.');
        } finally {
            spinnerCarga.classList.add('d-none');
        }
    }

    // ---- Envío del formulario ----
    form.addEventListener('submit', async (evento) => {
        evento.preventDefault();

        if (!form.checkValidity()) {
            evento.stopPropagation();
            form.classList.add('was-validated');
            return;
        }

        btnEnviar.disabled = true;
        btnEnviar.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Enviando...';

        const datosFormulario = new FormData(form);

        try {
            const respuesta = await fetch('guardar_comentario.php', {
                method: 'POST',
                body: datosFormulario
            });
            const resultado = await respuesta.json();

            if (resultado.exito) {
                mostrarAlerta('success', resultado.mensaje);
                form.reset();
                form.classList.remove('was-validated');
                contador.textContent = LIMITE_MENSAJE;

                // Insertar el nuevo comentario al inicio sin recargar todo
                sinComentarios.classList.add('d-none');
                contenedorComentarios.prepend(crearTarjetaComentario(resultado.comentario));
                totalComentarios.textContent = parseInt(totalComentarios.textContent || '0') + 1;
            } else {
                mostrarAlerta('danger', resultado.mensaje || 'Ocurrió un error al publicar tu comentario.');
            }
        } catch (error) {
            mostrarAlerta('danger', 'Error de conexión con el servidor. Intenta de nuevo.');
        } finally {
            btnEnviar.disabled = false;
            btnEnviar.innerHTML = '<i class="bi bi-send-fill"></i> Publicar comentario';
        }
    });

    // Cargar comentarios al iniciar la página
    cargarComentarios();
});

