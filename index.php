<?php
// index.php
// Página principal: plantilla Bootstrap + zona de comentarios
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Comentarios | PHP + Bootstrap</title>

    <!-- Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Estilos propios -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- ============ NAVBAR ============ -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-chat-square-text-fill me-2"></i>Sistema de Comentarios
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#comentar">Dejar comentario</a></li>
                    <li class="nav-item"><a class="nav-link" href="#lista-comentarios">Comentarios</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============ HERO / SECCIÓN INICIO ============ -->
    <header id="inicio" class="hero-section text-white text-center d-flex align-items-center">
        <div class="container">
            <h1 class="display-5 fw-bold"><i class="bi bi-chat-dots"></i> Comparte tu opinión</h1>
            <p class="lead">Un sistema de recepción, almacenamiento y publicación de comentarios hecho con HTML, CSS, JavaScript y PHP.</p>
        </div>
    </header>

    <main class="container my-5">

        <!-- ============ SECCIÓN: FORMULARIO ============ -->
        <section id="comentar" class="mb-5">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body p-4">
                            <h2 class="h4 mb-4 text-center">
                                <i class="bi bi-pencil-square text-primary"></i> Deja tu comentario
                            </h2>

                            <!-- Alertas dinámicas (JS) -->
                            <div id="alertaMensaje"></div>

                            <form id="formComentario" novalidate>
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre"
                                           placeholder="Tu nombre" maxlength="60" required>
                                    <div class="invalid-feedback">Por favor ingresa tu nombre.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="correo" class="form-label">Correo electrónico</label>
                                    <input type="email" class="form-control" id="correo" name="correo"
                                           placeholder="correo@ejemplo.com" maxlength="100" required>
                                    <div class="invalid-feedback">Ingresa un correo válido.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="mensaje" class="form-label">Comentario</label>
                                    <textarea class="form-control" id="mensaje" name="mensaje" rows="4"
                                              maxlength="500" placeholder="Escribe tu comentario aquí..." required></textarea>
                                    <div class="form-text text-end"><span id="contador">500</span> caracteres restantes</div>
                                    <div class="invalid-feedback">El comentario no puede estar vacío.</div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-3" id="btnEnviar">
                                        <i class="bi bi-send-fill"></i> Publicar comentario
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ SECCIÓN: LISTA DE COMENTARIOS ============ -->
        <section id="lista-comentarios">
            <h2 class="h4 mb-4 text-center">
                <i class="bi bi-chat-square-quote text-primary"></i> Comentarios de la comunidad
                <span class="badge bg-secondary rounded-pill" id="totalComentarios">0</span>
            </h2>

            <div id="spinnerCarga" class="text-center my-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
            </div>

            <div id="contenedorComentarios" class="row g-4"></div>

            <div id="sinComentarios" class="text-center text-muted d-none">
                <i class="bi bi-inbox display-4"></i>
                <p class="mt-2">Aún no hay comentarios. ¡Sé el primero en comentar!</p>
            </div>
        </section>

    </main>

    <!-- ============ FOOTER ============ -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date("Y"); ?> Sistema de Comentarios — Práctica HTML, CSS, JS y PHP</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Script propio -->
    <script src="js/script.js"></script>
</body>
</html>
