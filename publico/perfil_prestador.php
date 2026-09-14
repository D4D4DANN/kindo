<?php
define('APP_PATH', dirname(__DIR__));

require_once APP_PATH . '/modulos/controlador.php';

$controladorPrestador = new controladorprestador();
$controladorServicio = new controladorservicio();

$idPrestador = filter_input(INPUT_GET, 'id_prestador', FILTER_VALIDATE_INT);
$prestador = $idPrestador ? $controladorPrestador->consultar($idPrestador) : false;

if (!$prestador || $prestador['estado'] !== 'activo') {
    http_response_code(404);
    die('Prestador no encontrado');
}

$servicios = $controladorServicio->porPrestador($idPrestador);
$raiz = '../';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($prestador['nombre_comercial']); ?> | Kindo</title>

    <link rel="icon" type="image/png" href="../assets/img/icono-servicios.png">
    <link href="../css/iconos.css?v=45" rel="stylesheet">
    <link href="../css/styles.css?v=45" rel="stylesheet">
    <link href="../css/material3_tokens.css?v=41" rel="stylesheet">
    <link href="../css/material3_components.css?v=41" rel="stylesheet">
    <link href="../css/material3_responsive.css?v=45" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/encabezado.php'; ?>

    <main class="section">
        <div class="container">
            <div class="profile-box">
                <div class="profile-cover"></div>

                <div class="profile-main">
                    <div class="profile-photo">
                        <?php echo strtoupper(substr($prestador['nombre_comercial'], 0, 2)); ?>
                    </div>

                    <h1><?php echo htmlspecialchars($prestador['nombre_comercial']); ?></h1>

                    <span class="badge badge-verified">
                        <span class="ui-icon ui-icon-check"></span>
                        <?php echo ucfirst($prestador['estado_verificacion']); ?>
                    </span>

                    <p><b><?php echo htmlspecialchars($prestador['especialidad']); ?></b></p>
                    <p><?php echo nl2br(htmlspecialchars($prestador['descripcion'])); ?></p>

                    <div class="service-meta">
                        <span>
                            <span class="ui-icon ui-icon-pin"></span>
                            <?php echo htmlspecialchars($prestador['direccion']); ?>
                        </span>

                        <span>
                            <span class="ui-icon ui-icon-clock"></span>
                            <?php echo htmlspecialchars($prestador['disponibilidad']); ?>
                        </span>

                        <span>
                            Radio aproximado: <?php echo (int)$prestador['radio_cobertura']; ?> km
                        </span>
                    </div>
                </div>
            </div>

            <section class="section">
                <div class="section-heading">
                    <div>
                        <h2>Servicios publicados</h2>
                    </div>
                </div>

                <div class="service-grid">
                    <?php while ($servicio = mysqli_fetch_assoc($servicios)): ?>
                        <?php if ($servicio['estado'] !== 'activo') continue; ?>

                        <article class="service-card">
                            <span class="badge">
                                <?php echo htmlspecialchars($servicio['nombre_categoria']); ?>
                            </span>

                            <h3><?php echo htmlspecialchars($servicio['nombre_servicio']); ?></h3>
                            <p class="muted"><?php echo htmlspecialchars($servicio['descripcion']); ?></p>

                            <div class="price">
                                $<?php echo number_format((float)$servicio['precio_base'], 2); ?> MXN
                            </div>

                            <a
                                class="btn btn-primary"
                                href="detalle_servicio.php?id_servicio=<?php echo $servicio['id_servicio']; ?>"
                            >
                                Ver servicio
                            </a>
                        </article>
                    <?php endwhile; ?>
                </div>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/pie.php'; ?>
    <script src="../js/material3.js?v=42"></script>
</body>
</html>
