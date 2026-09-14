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
    || (int)($_SESSION['bandera'] ?? 0) !== 3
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
    <title>Panel de cliente | Kindo</title>

    <link rel="icon" type="image/png" href="assets/img/icono-servicios.png">
    <link href="css/iconos.css?v=45" rel="stylesheet">
    <link href="css/styles.css?v=45" rel="stylesheet">
    <link href="css/material3_tokens.css?v=41" rel="stylesheet">
    <link href="css/material3_components.css?v=41" rel="stylesheet">
    <link href="css/material3_responsive.css?v=45" rel="stylesheet">
    <link href="css/admin.css?v=45" rel="stylesheet">
    <link href="css/admin_alertas.css?v=42" rel="stylesheet">
</head>
<body class="admin-body role-panel client-panel">
    <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop" aria-hidden="true"></div>

    <div class="admin-shell">
        <aside class="admin-sidebar" id="adminSidebar">
            <a class="admin-brand" href="index4.php?cargar=iniciocliente">
                <img
                    src="assets/img/logo-kindo-oscuro.png?v=1"
                    alt="Kindo"
                    width="829"
                    height="300"
                    class="admin-brand-logo"
                >
                <span class="admin-brand-text">
                    <small>Lo que necesitas,<br>cuando lo necesitas.</small>
                </span>
            </a>

            <nav class="admin-menu">
                <a class="admin-menu-link" data-section="inicio" href="index4.php?cargar=iniciocliente">
                    <span class="ui-icon ui-icon-home"></span>
                    <span>Inicio</span>
                </a>

                <a class="admin-menu-link" data-section="solicitudes" href="index4.php?cargar=missolicitudes">
                    <span class="ui-icon ui-icon-request"></span>
                    <span>Mis solicitudes</span>
                </a>

                <a class="admin-menu-link" data-section="favoritos" href="index4.php?cargar=favoritoscliente">
                    <span class="ui-icon ui-icon-heart"></span>
                    <span>Favoritos</span>
                </a>

                <a class="admin-menu-link" data-section="perfil" href="index4.php?cargar=perfilcliente">
                    <span class="ui-icon ui-icon-profile"></span>
                    <span>Mi perfil</span>
                </a>
            </nav>

            <div class="admin-sidebar-bottom">
                <a class="admin-menu-link" href="index.php">
                    <span class="ui-icon ui-icon-globe"></span>
                    <span>Ir al sitio público</span>
                </a>
                <a class="admin-menu-link" href="mailto:soporte@kindo.mx">
                    <span class="ui-icon ui-icon-comment"></span>
                    <span>Centro de ayuda</span>
                </a>
                <a class="admin-menu-link logout-link" href="index4.php?cargar=cerrar" data-confirm-action data-confirm-title="Cerrar sesión" data-confirm-message="¿Quieres cerrar tu sesión en Kindo?" data-confirm-accept="Cerrar sesión">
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
                    <h1 data-admin-title>Inicio</h1>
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


    <a
        class="md-fab md-fab--extended"
        href="index4.php?cargar=missolicitudes"
        aria-label="Crear una nueva solicitud de servicio"
    >
        <span class="ui-icon ui-icon-plus" aria-hidden="true"></span>
        <span class="md-fab-label">Nueva solicitud</span>
    </a>

    <script src="js/scripts.js?v=45"></script>
    <script src="js/confirmar-eliminar.js?v=42"></script>
    <script src="js/alertas-crud.js?v=42"></script>
    <script src="js/material3.js?v=42"></script>
</body>
</html>
