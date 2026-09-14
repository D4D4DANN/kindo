<?php
session_start();

define('APP_PATH', dirname(__DIR__));
require_once APP_PATH . '/modulos/controlador.php';

$controladorServicio = new controladorservicio();
$controladorComentario = new controladorcomentario();

$id_servicio = filter_input(INPUT_GET, 'id_servicio', FILTER_VALIDATE_INT);
$servicio = $id_servicio
    ? $controladorServicio->consultar($id_servicio)
    : false;

if (!$servicio) {
    http_response_code(404);
    die('Servicio no encontrado');
}

$mensajeComentario = '';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['publicar_comentario'])
) {
    if (
        isset($_SESSION['validada'])
        && $_SESSION['validada'] == 1
        && (int)($_SESSION['bandera'] ?? 0) === 3
    ) {
        $texto = trim($_POST['comentario'] ?? '');

        if ($texto !== '') {
            $controladorComentario->crear(
                $_SESSION['id_usuario'],
                $id_servicio,
                $texto,
                'visible'
            );

            header(
                'Location: detalle_servicio.php?id_servicio=' . $id_servicio . '#comentarios'
            );
            exit;
        }

        $mensajeComentario = 'Escribe un comentario antes de publicarlo.';
    } else {
        $mensajeComentario = 'Inicia sesión como cliente para publicar un comentario.';
    }
}

$comentarios = $controladorComentario->porServicio($id_servicio);
$raiz = '../';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($servicio['nombre_servicio']); ?> | Kindo</title>

    <link rel="icon" type="image/png" href="../assets/img/icono-servicios.png">
    <link href="../css/iconos.css?v=45" rel="stylesheet">
    <link href="../css/styles.css?v=45" rel="stylesheet">
    <link href="../css/material3_tokens.css?v=41" rel="stylesheet">
    <link href="../css/material3_components.css?v=41" rel="stylesheet">
    <link href="../css/material3_responsive.css?v=45" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/encabezado.php'; ?>

    <section class="page-hero">
        <div class="container">
            <span class="badge"><?php echo htmlspecialchars($servicio['nombre_categoria']); ?></span>
            <h1><?php echo htmlspecialchars($servicio['nombre_servicio']); ?></h1>
            <p>Publicado por <?php echo htmlspecialchars($servicio['nombre_comercial']); ?></p>
        </div>
    </section>

    <main class="section">
        <div class="container detail-layout">
            <article class="detail-card">
                <h2>Descripción del servicio</h2>
                <p><?php echo nl2br(htmlspecialchars($servicio['descripcion'])); ?></p>

                <ul class="detail-list">
                    <li>
                        <span class="ui-icon ui-icon-clock"></span>
                        <b>Tiempo estimado:</b>
                        <?php echo htmlspecialchars($servicio['tiempo_estimado']); ?>
                    </li>
                    <li>
                        <span class="ui-icon ui-icon-services"></span>
                        <b>Modalidad:</b>
                        <?php echo ucfirst(str_replace('_', ' ', $servicio['modalidad'])); ?>
                    </li>
                    <li>
                        <span class="ui-icon ui-icon-phone"></span>
                        <b>Contacto:</b>
                        disponible al iniciar sesión y solicitar.
                    </li>
                </ul>
            </article>

            <aside class="side-card">
                <span class="badge badge-verified">
                    <span class="ui-icon ui-icon-check"></span>
                    Prestador verificado
                </span>

                <h2><?php echo htmlspecialchars($servicio['nombre_comercial']); ?></h2>
                <p class="muted"><?php echo htmlspecialchars($servicio['especialidad']); ?></p>

                <div class="price">
                    Desde $<?php echo number_format((float)$servicio['precio_base'], 2); ?> MXN
                </div>

                <a class="btn btn-primary full-width" href="../login.php">
                    Solicitar servicio
                </a>

                <a
                    class="btn btn-secondary full-width service-profile-link"
                    href="perfil_prestador.php?id_prestador=<?php echo $servicio['id_prestador']; ?>"
                >
                    Ver perfil del prestador
                </a>
            </aside>
        </div>

        <section class="container comments-section" id="comentarios">
            <div class="section-heading">
                <div>
                    <h2>Comentarios sobre el servicio</h2>
                    <p>Preguntas y comentarios publicados por clientes de la plataforma.</p>
                </div>
            </div>

            <?php if ($mensajeComentario !== ''): ?>
                <div class="form-notice" role="alert" data-focus-on-load>
                    <?php echo htmlspecialchars($mensajeComentario); ?>
                </div>
            <?php endif; ?>

            <?php if (
                isset($_SESSION['validada'])
                && $_SESSION['validada'] == 1
                && (int)($_SESSION['bandera'] ?? 0) === 3
            ): ?>
                <form method="post" class="comment-form-public" data-submit-loading>
                    <label for="comentario">Agregar comentario</label>
                    <textarea
                        id="comentario"
                        name="comentario"
                        maxlength="800"
                        required
                        placeholder="Escribe una pregunta o comentario sobre este servicio..."
                    ></textarea>
                    <button
                        class="btn btn-primary"
                        type="submit"
                        name="publicar_comentario"
                        data-loading-label="Publicando comentario"
                    >
                        <span class="ui-icon ui-icon-comment" aria-hidden="true"></span>
                        Publicar comentario
                    </button>
                </form>
            <?php else: ?>
                <div class="comment-login-box">
                    <span class="ui-icon ui-icon-lock"></span>
                    <span>Inicia sesión como cliente para comentar.</span>
                    <a class="btn btn-secondary" href="../login.php">Iniciar sesión</a>
                </div>
            <?php endif; ?>

            <div class="comments-list">
                <?php if ($comentarios && mysqli_num_rows($comentarios) > 0): ?>
                    <?php while ($comentario = mysqli_fetch_assoc($comentarios)): ?>
                        <article class="comment-public-card">
                            <div class="comment-public-head">
                                <div class="provider-avatar comment-avatar">
                                    <?php echo strtoupper(substr($comentario['cliente'], 0, 2)); ?>
                                </div>
                                <div>
                                    <strong><?php echo htmlspecialchars($comentario['cliente']); ?></strong>
                                    <small>
                                        <?php echo date('d/m/Y H:i', strtotime($comentario['fecha_registro'])); ?>
                                    </small>
                                </div>
                            </div>
                            <p><?php echo nl2br(htmlspecialchars($comentario['comentario'])); ?></p>
                        </article>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="comments-empty">
                        <span class="ui-icon ui-icon-comment"></span>
                        <div>
                            <strong>Aún no hay comentarios</strong>
                            <p class="muted">Sé la primera persona en dejar una pregunta sobre este servicio.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/pie.php'; ?>
    <script src="../js/material3.js?v=42"></script>
</body>
</html>
