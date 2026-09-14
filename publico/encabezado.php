<?php
$raiz = isset($raiz) ? $raiz : '../';
$paginaActual = basename($_SERVER['PHP_SELF'] ?? '');

/**
 * El menú público conserva la lógica sencilla de Rutea,
 * pero agrupa vistas de detalle dentro de su sección principal.
 */
function seccionMenuPublico($paginaActual)
{
    $mapa = [
        'index.php' => 'inicio',
        'servicios.php' => 'servicios',
        'detalle_servicio.php' => 'servicios',
        'prestadores.php' => 'prestadores',
        'perfil_prestador.php' => 'prestadores',
        'como_funciona.php' => 'como-funciona',
        'contacto.php' => 'contacto',
        'login.php' => 'login',
        'registro.php' => 'login'
    ];

    return $mapa[$paginaActual] ?? '';
}

function claseMenuPublico($seccion, $seccionActual)
{
    return $seccion === $seccionActual ? ' active' : '';
}

function ariaMenuPublico($seccion, $seccionActual)
{
    return $seccion === $seccionActual ? ' aria-current="page"' : '';
}

$seccionActual = seccionMenuPublico($paginaActual);
?>

<nav class="navbar md-top-app-bar" aria-label="Navegación principal">
    <div class="container">
        <a class="navbar-brand" href="<?php echo $raiz; ?>index.php" aria-label="Kindo - Inicio">
            <img
                src="<?php echo $raiz; ?>assets/img/logo-kindo-claro.png?v=1"
                alt="Kindo"
                width="829"
                height="300"
            >
        </a>

        <button
            class="nav-toggle"
            type="button"
            aria-label="Abrir menú de navegación"
            aria-expanded="false"
            aria-controls="menuPublico"
        >
            <span class="ui-icon ui-icon-menu" aria-hidden="true"></span>
        </button>

        <div class="nav-links" id="menuPublico">
            <a
                class="nav-link<?php echo claseMenuPublico('inicio', $seccionActual); ?>"
                href="<?php echo $raiz; ?>index.php"
                <?php echo ariaMenuPublico('inicio', $seccionActual); ?>
            >Inicio</a>

            <a
                class="nav-link<?php echo claseMenuPublico('servicios', $seccionActual); ?>"
                href="<?php echo $raiz; ?>publico/servicios.php"
                <?php echo ariaMenuPublico('servicios', $seccionActual); ?>
            >Servicios</a>

            <a
                class="nav-link<?php echo claseMenuPublico('prestadores', $seccionActual); ?>"
                href="<?php echo $raiz; ?>publico/prestadores.php"
                <?php echo ariaMenuPublico('prestadores', $seccionActual); ?>
            >Prestadores</a>

            <a
                class="nav-link<?php echo claseMenuPublico('como-funciona', $seccionActual); ?>"
                href="<?php echo $raiz; ?>publico/como_funciona.php"
                <?php echo ariaMenuPublico('como-funciona', $seccionActual); ?>
            >Cómo funciona</a>

            <a
                class="nav-link<?php echo claseMenuPublico('contacto', $seccionActual); ?>"
                href="<?php echo $raiz; ?>publico/contacto.php"
                <?php echo ariaMenuPublico('contacto', $seccionActual); ?>
            >Contacto</a>

            <a
                class="btn btn-primary nav-login-btn"
                href="<?php echo $raiz; ?>login.php"
                <?php echo ariaMenuPublico('login', $seccionActual); ?>
            >
                <span class="ui-icon ui-icon-user" aria-hidden="true"></span>
                Iniciar sesión
            </a>
        </div>
    </div>
    <div class="nav-backdrop" data-nav-backdrop hidden aria-hidden="true"></div>
</nav>
