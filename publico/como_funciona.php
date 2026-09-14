<?php
$raiz = '../';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cómo funciona | Kindo</title>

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
            <h1>¿Cómo funciona Kindo?</h1>
            <p class="muted">La plataforma organiza el contacto entre clientes y prestadores locales.</p>
        </div>
    </section>

    <main class="section">
        <div class="container">
            <div class="steps">
                <div class="step">
                    <span class="step-number">1</span>
                    <h3>Busca un servicio</h3>
                    <p>Consulta el catálogo o los perfiles de prestadores verificados.</p>
                </div>

                <div class="step">
                    <span class="step-number">2</span>
                    <h3>Crea tu solicitud</h3>
                    <p>Indica qué necesitas, dónde y un presupuesto aproximado si lo deseas.</p>
                </div>

                <div class="step">
                    <span class="step-number">3</span>
                    <h3>Recibe cotización</h3>
                    <p>El prestador puede responder con monto, descripción y tiempo estimado.</p>
                </div>
            </div>

            <div class="cta">
                <div>
                    <h2>Primera versión</h2>
                    <p>No procesa pagos ni usa APIs externas. Los acuerdos de pago se realizan fuera de la plataforma.</p>
                </div>

                <a class="btn btn-accent" href="../registro.php">Crear cuenta</a>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/pie.php'; ?>
    <script src="../js/material3.js?v=42"></script>
</body>
</html>
