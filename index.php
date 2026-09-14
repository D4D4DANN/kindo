<?php
define('BASE_URL', '');
define('APP_PATH', __DIR__);

require_once __DIR__ . '/modulos/controlador.php';

$controladorCategoria = new controladorcategoria();
$controladorServicio = new controladorservicio();
$controladorPrestador = new controladorprestador();

$categorias = $controladorCategoria->activas();
$servicios = $controladorServicio->activos();
$prestadores = $controladorPrestador->verificados();
$raiz = '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta
        name="description"
        content="Kindo conecta clientes con prestadores de servicios locales en Ocosingo, Chiapas."
    >
    <title>Kindo | Lo que necesitas, cuando lo necesitas</title>

    <link rel="icon" type="image/png" href="assets/img/icono-servicios.png">
    <link href="css/iconos.css?v=45" rel="stylesheet">
    <link href="css/styles.css?v=45" rel="stylesheet">
    <link href="css/material3_tokens.css?v=41" rel="stylesheet">
    <link href="css/material3_components.css?v=41" rel="stylesheet">
    <link href="css/material3_responsive.css?v=45" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/publico/encabezado.php'; ?>

    <header class="masthead">
        <div class="container hero-grid">
            <div>
                <span class="hero-eyebrow">
                    <span class="ui-icon ui-icon-pin"></span>
                    Servicios locales en Ocosingo
                </span>

                <h1 class="hero-title">Encuentra al profesional que necesitas.</h1>
                <p class="hero-subtitle">
                    Consulta prestadores, compara servicios y envía una solicitud desde una sola plataforma.
                </p>

                <form
                    class="hero-search"
                    action="publico/servicios.php"
                    method="get"
                    role="search"
                    aria-label="Buscar servicios"
                >
                    <label class="visually-hidden" for="buscar-inicio">Servicio, categoría o prestador</label>
                    <input
                        id="buscar-inicio"
                        type="search"
                        name="buscar"
                        maxlength="100"
                        placeholder="Electricista, plomero, técnico..."
                    >
                    <button class="btn btn-primary" type="submit">
                        <span class="ui-icon ui-icon-search" aria-hidden="true"></span>
                        Buscar
                    </button>
                </form>
            </div>

            <div class="hero-visual">
                <div class="hero-visual-grid">
                    <div class="mini-service">
                        <span class="ui-icon ui-icon-electric ui-icon-lg"></span>
                        <strong>Electricidad</strong>
                        <small>Instalación y reparación</small>
                    </div>

                    <div class="mini-service">
                        <span class="ui-icon ui-icon-plumbing ui-icon-lg"></span>
                        <strong>Plomería</strong>
                        <small>Fugas y mantenimiento</small>
                    </div>

                    <div class="mini-service">
                        <span class="ui-icon ui-icon-technology ui-icon-lg"></span>
                        <strong>Tecnología</strong>
                        <small>Soporte y redes</small>
                    </div>

                    <div class="mini-service">
                        <span class="ui-icon ui-icon-construction ui-icon-lg"></span>
                        <strong>Hogar</strong>
                        <small>Construcción y mejoras</small>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="section-heading">
                <div>
                    <h2>Explora por categoría</h2>
                    <p>Encuentra rápidamente el tipo de servicio que necesitas.</p>
                </div>
                <a class="btn btn-secondary" href="publico/servicios.php">Ver todos</a>
            </div>

            <div class="category-grid">
                <?php $contador = 0; ?>
                <?php while ($categoria = mysqli_fetch_assoc($categorias)): ?>
                    <?php if ($contador++ >= 6) break; ?>

                    <a
                        class="category-card md-state-layer"
                        href="publico/servicios.php?buscar=<?php echo urlencode($categoria['nombre_categoria']); ?>"
                    >
                        <span class="category-icon">
                            <span
                                class="ui-icon ui-icon-<?php echo htmlspecialchars($categoria['icono']); ?> ui-icon-lg"
                            ></span>
                        </span>
                        <h3><?php echo htmlspecialchars($categoria['nombre_categoria']); ?></h3>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container">
            <div class="section-heading">
                <div>
                    <h2>Servicios destacados</h2>
                    <p>Opciones publicadas por prestadores verificados.</p>
                </div>
            </div>

            <div class="service-grid">
                <?php $contador = 0; ?>
                <?php while ($servicio = mysqli_fetch_assoc($servicios)): ?>
                    <?php if ($contador++ >= 6) break; ?>
                    <?php
                        $descripcion = $servicio['descripcion'];
                        if (strlen($descripcion) > 110) {
                            $descripcion = substr($descripcion, 0, 107) . '...';
                        }
                    ?>

                    <article class="service-card">
                        <div class="service-top">
                            <span class="badge">
                                <?php echo htmlspecialchars($servicio['nombre_categoria']); ?>
                            </span>
                            <span class="rating">
                                <span class="ui-icon ui-icon-star"></span>
                                Local
                            </span>
                        </div>

                        <h3><?php echo htmlspecialchars($servicio['nombre_servicio']); ?></h3>
                        <p class="muted"><?php echo htmlspecialchars($descripcion); ?></p>

                        <div class="service-meta">
                            <span>
                                <span class="ui-icon ui-icon-user"></span>
                                <?php echo htmlspecialchars($servicio['nombre_comercial']); ?>
                            </span>
                            <span>
                                <span class="ui-icon ui-icon-clock"></span>
                                <?php echo htmlspecialchars($servicio['tiempo_estimado']); ?>
                            </span>
                        </div>

                        <div class="price">
                            Desde $<?php echo number_format((float)$servicio['precio_base'], 2); ?>
                        </div>

                        <a
                            class="btn btn-primary"
                            href="publico/detalle_servicio.php?id_servicio=<?php echo $servicio['id_servicio']; ?>"
                        >
                            Ver servicio
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading">
                <div>
                    <h2>Prestadores verificados</h2>
                    <p>Perfiles profesionales disponibles en la plataforma.</p>
                </div>
                <a class="btn btn-secondary" href="publico/prestadores.php">Ver prestadores</a>
            </div>

            <div class="provider-grid">
                <?php $contador = 0; ?>
                <?php while ($prestador = mysqli_fetch_assoc($prestadores)): ?>
                    <?php if ($contador++ >= 3) break; ?>
                    <?php
                        $descripcion = $prestador['descripcion'];
                        if (strlen($descripcion) > 120) {
                            $descripcion = substr($descripcion, 0, 117) . '...';
                        }
                    ?>

                    <article class="provider-card">
                        <div class="provider-head">
                            <div class="provider-avatar">
                                <?php echo strtoupper(substr($prestador['nombre_comercial'], 0, 2)); ?>
                            </div>
                            <div>
                                <h3><?php echo htmlspecialchars($prestador['nombre_comercial']); ?></h3>
                                <span class="badge badge-verified">
                                    <span class="ui-icon ui-icon-check"></span>
                                    Verificado
                                </span>
                            </div>
                        </div>

                        <p><?php echo htmlspecialchars($prestador['especialidad']); ?></p>
                        <p><?php echo htmlspecialchars($descripcion); ?></p>

                        <a
                            class="btn btn-secondary"
                            href="publico/perfil_prestador.php?id_prestador=<?php echo $prestador['id_prestador']; ?>"
                        >
                            Ver perfil
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container">
            <div class="section-heading">
                <div>
                    <h2>¿Cómo funciona?</h2>
                    <p>Un proceso sencillo, sin pagos en línea en esta primera versión.</p>
                </div>
            </div>

            <div class="steps">
                <div class="step">
                    <span class="step-number">1</span>
                    <h3>Busca</h3>
                    <p>Encuentra un servicio o revisa los perfiles de los prestadores.</p>
                </div>

                <div class="step">
                    <span class="step-number">2</span>
                    <h3>Solicita</h3>
                    <p>Regístrate como cliente y describe el trabajo que necesitas.</p>
                </div>

                <div class="step">
                    <span class="step-number">3</span>
                    <h3>Recibe una cotización</h3>
                    <p>El prestador revisa la solicitud y puede enviarte una cotización.</p>
                </div>
            </div>

            <div class="cta">
                <div>
                    <h2>¿Ofreces un servicio en Ocosingo?</h2>
                    <p>Crea tu cuenta como prestador y publica tu perfil profesional.</p>
                </div>
                <a class="btn btn-accent" href="registro.php">Registrarme como prestador</a>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/publico/pie.php'; ?>
    <script src="js/material3.js?v=42"></script>
</body>
</html>
