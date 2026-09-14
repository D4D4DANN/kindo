<?php
define('APP_PATH', dirname(__DIR__));

require_once APP_PATH . '/modulos/controlador.php';

$controlador = new controladorservicio();
$buscar = trim($_GET['buscar'] ?? '');

if ($buscar !== '') {
    $resultado = $controlador->buscar($buscar);
} else {
    $resultado = $controlador->activos();
}

$raiz = '../';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Servicios | Kindo</title>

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
            <h1>Servicios en Ocosingo</h1>
            <p class="muted">Explora servicios disponibles y consulta el perfil del prestador.</p>

            <form
                class="hero-search public-services-search"
                method="get"
                role="search"
                aria-label="Buscar en el catálogo"
            >
                <label class="visually-hidden" for="buscar-servicios">Servicio, categoría o prestador</label>
                <input
                    id="buscar-servicios"
                    type="search"
                    name="buscar"
                    value="<?php echo htmlspecialchars($buscar); ?>"
                    placeholder="Buscar servicio, categoría o prestador..."
                >
                <button class="btn btn-primary" type="submit">
                    <span class="ui-icon ui-icon-search" aria-hidden="true"></span>
                    Buscar
                </button>
            </form>
        </div>
    </section>

    <main class="section">
        <div class="container">
            <div class="service-grid">
                <?php $hayResultados = false; ?>

                <?php while ($servicio = mysqli_fetch_assoc($resultado)): ?>
                    <?php
                        $hayResultados = true;
                        $descripcion = $servicio['descripcion'];

                        if (strlen($descripcion) > 130) {
                            $descripcion = substr($descripcion, 0, 127) . '...';
                        }
                    ?>

                    <article class="service-card md-card md-card--elevated">
                        <div class="service-top">
                            <span class="badge">
                                <?php echo htmlspecialchars($servicio['nombre_categoria']); ?>
                            </span>

                            <span class="badge badge-verified">
                                <span class="ui-icon ui-icon-check"></span>
                                Verificado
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
                            href="detalle_servicio.php?id_servicio=<?php echo $servicio['id_servicio']; ?>"
                        >
                            Ver detalle
                        </a>
                    </article>
                <?php endwhile; ?>

                <?php if (!$hayResultados): ?>
                    <div class="content-card">
                        <h3>No encontramos resultados</h3>
                        <p class="muted">Prueba con otro término de búsqueda.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/pie.php'; ?>
    <script src="../js/material3.js?v=42"></script>
</body>
</html>
