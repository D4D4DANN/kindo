<?php
define('BASE_URL', '');
define('APP_PATH', __DIR__);

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

session_start();

if (
    !isset($_SESSION['validada'])
    || $_SESSION['validada'] != 1
    || (int)($_SESSION['bandera'] ?? 0) !== 1
) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/modulos/enrutador.php';
require_once __DIR__ . '/modulos/controlador.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administración | Kindo</title>

    <link rel="icon" type="image/png" href="assets/img/icono-servicios.png">
    <link href="css/iconos.css?v=45" rel="stylesheet">
    <link href="css/styles.css?v=45" rel="stylesheet">
    <link href="css/material3_tokens.css?v=41" rel="stylesheet">
    <link href="css/material3_components.css?v=41" rel="stylesheet">
    <link href="css/material3_responsive.css?v=45" rel="stylesheet">
    <link href="css/admin.css?v=45" rel="stylesheet">
    <link href="css/admin_alertas.css?v=41" rel="stylesheet">
</head>
<body class="admin-body">
    <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop" aria-hidden="true"></div>

    <div class="admin-shell">
        <aside class="admin-sidebar" id="adminSidebar">
            <a class="admin-brand" href="index2.php?cargar=inicioprestador">
                <img
                    src="assets/img/logo-kindo-oscuro.png?v=1"
                    alt="Kindo"
                    width="829"
                    height="300"
                    class="admin-brand-logo"
                >

                <span class="admin-brand-text">
                    <small>Panel de administración</small>
                </span>
            </a>

            <nav class="admin-menu">
                <a
                    class="admin-menu-link"
                    data-section="prestadores"
                    href="index2.php?cargar=inicioprestador"
                >
                    <span class="ui-icon ui-icon-providers"></span>
                    <span>Prestadores</span>
                </a>

                <a
                    class="admin-menu-link"
                    data-section="servicios"
                    href="index2.php?cargar=inicioservicio"
                >
                    <span class="ui-icon ui-icon-services"></span>
                    <span>Servicios</span>
                </a>

                <a
                    class="admin-menu-link"
                    data-section="categorias"
                    href="index2.php?cargar=iniciocategoria"
                >
                    <span class="ui-icon ui-icon-category"></span>
                    <span>Categorías</span>
                </a>

                <a
                    class="admin-menu-link"
                    data-section="usuarios"
                    href="index2.php?cargar=iniciousuario"
                >
                    <span class="ui-icon ui-icon-users"></span>
                    <span>Usuarios</span>
                </a>

                <a
                    class="admin-menu-link"
                    data-section="solicitudes"
                    href="index2.php?cargar=iniciosolicitud"
                >
                    <span class="ui-icon ui-icon-request"></span>
                    <span>Solicitudes</span>
                </a>

                <a
                    class="admin-menu-link"
                    data-section="cotizaciones"
                    href="index2.php?cargar=iniciocotizacion"
                >
                    <span class="ui-icon ui-icon-quote"></span>
                    <span>Cotizaciones</span>
                </a>

                <a
                    class="admin-menu-link"
                    data-section="ordenes"
                    href="index2.php?cargar=inicioorden"
                >
                    <span class="ui-icon ui-icon-orders"></span>
                    <span>Órdenes</span>
                </a>

                <a
                    class="admin-menu-link"
                    data-section="resenas"
                    href="index2.php?cargar=inicioresena"
                >
                    <span class="ui-icon ui-icon-reviews"></span>
                    <span>Reseñas</span>
                </a>

                <a
                    class="admin-menu-link"
                    data-section="comentarios"
                    href="index2.php?cargar=iniciocomentario"
                >
                    <span class="ui-icon ui-icon-comment"></span>
                    <span>Comentarios</span>
                </a>

                <a
                    class="admin-menu-link"
                    data-section="reportes"
                    href="index2.php?cargar=inicioreportes"
                >
                    <span class="ui-icon ui-icon-file"></span>
                    <span>Reportes PDF</span>
                </a>
            </nav>

            <div class="admin-sidebar-bottom">
                <a class="admin-menu-link" href="index.php">
                    <span class="ui-icon ui-icon-globe"></span>
                    <span>Sitio público</span>
                </a>

                <a class="admin-menu-link logout-link" href="index2.php?cargar=cerrar">
                    <span class="ui-icon ui-icon-logout"></span>
                    <span>Cerrar sesión</span>
                </a>
            </div>
        </aside>

        <section class="admin-content">
            <header class="admin-topbar">
                <div class="admin-topbar-left">
                    <button
                        class="admin-menu-toggle"
                        type="button"
                        id="adminMenuToggle"
                        aria-controls="adminSidebar"
                        aria-expanded="false"
                        aria-label="Abrir menú"
                    >
                        <span class="ui-icon ui-icon-menu"></span>
                    </button>

                    <h1 data-admin-title>Panel de Administración</h1>
                </div>

                <div class="admin-user-pill">
                    <span class="ui-icon ui-icon-user"></span>
                    <span><?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                </div>
            </header>

            <main class="admin-main">
                <?php
                    $enrutador = new enrutador();

                    if ($enrutador->validarGet(@$_GET['cargar'])) {
                        $enrutador->cargarVista($_GET['cargar']);
                    }
                ?>
            </main>
        </section>
    </div>

    <script src="js/scripts.js?v=45"></script>
    <script src="js/confirmar-eliminar.js?v=41"></script>
    <script src="js/alertas-crud.js?v=42"></script>
    <script src="js/material3.js?v=42"></script>
</body>
</html>
