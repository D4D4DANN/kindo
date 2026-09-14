<?php
$raiz = '../';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contacto | Kindo</title>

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
            <h1>Contacto</h1>
            <p class="muted">Información de la plataforma Kindo.</p>
        </div>
    </section>

    <main class="section">
        <div class="container contact-grid">
            <div class="contact-card">
                <h2>Información</h2>
                <p>
                    <span class="ui-icon ui-icon-pin"></span>
                    Ocosingo, Chiapas, México
                </p>
                <p>
                    <span class="ui-icon ui-icon-mail"></span>
                    contacto@serviciosocosingo.local
                </p>
                <p>
                    <span class="ui-icon ui-icon-clock"></span>
                    Atención administrativa de lunes a viernes.
                </p>
            </div>

            <div class="contact-card">
                <h2>¿Necesitas un servicio?</h2>
                <p class="muted">
                    La forma correcta de contactar a un prestador es registrarte,
                    elegir un servicio y generar una solicitud.
                </p>
                <a class="btn btn-primary" href="../registro.php">Crear cuenta</a>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/pie.php'; ?>
    <script src="../js/material3.js?v=42"></script>
</body>
</html>
