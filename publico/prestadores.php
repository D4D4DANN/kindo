<?php
define('APP_PATH', dirname(__DIR__));

require_once APP_PATH . '/modulos/controlador.php';

$controlador = new controladorprestador();
$resultado = $controlador->verificados();
$raiz = '../';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Prestadores | Kindo</title>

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
            <h1>Prestadores verificados</h1>
            <p class="muted">Consulta perfiles profesionales disponibles en Ocosingo.</p>
        </div>
    </section>

    <main class="section">
        <div class="container provider-grid">
            <?php while ($prestador = mysqli_fetch_assoc($resultado)): ?>
                <?php
                    $descripcion = $prestador['descripcion'];
                    if (strlen($descripcion) > 150) {
                        $descripcion = substr($descripcion, 0, 147) . '...';
                    }
                ?>

                <article class="provider-card md-card md-card--elevated">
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

                    <p><b><?php echo htmlspecialchars($prestador['especialidad']); ?></b></p>
                    <p><?php echo htmlspecialchars($descripcion); ?></p>
                    <p class="muted">
                        <span class="ui-icon ui-icon-clock"></span>
                        <?php echo htmlspecialchars($prestador['disponibilidad']); ?>
                    </p>

                    <a
                        class="btn btn-secondary"
                        href="perfil_prestador.php?id_prestador=<?php echo $prestador['id_prestador']; ?>"
                    >
                        Ver perfil
                    </a>
                </article>
            <?php endwhile; ?>
        </div>
    </main>

    <?php include __DIR__ . '/pie.php'; ?>
    <script src="../js/material3.js?v=42"></script>
</body>
</html>
