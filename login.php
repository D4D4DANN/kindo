<?php
session_start();

if (isset($_SESSION['validada']) && $_SESSION['validada'] == 1) {
    if ((int)$_SESSION['bandera'] === 1) {
        header('Location: index2.php');
        exit;
    }

    if ((int)$_SESSION['bandera'] === 2) {
        header('Location: index3.php');
        exit;
    }

    if ((int)$_SESSION['bandera'] === 3) {
        header('Location: index4.php');
        exit;
    }
}

$raiz = '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | Kindo</title>

    <link rel="icon" type="image/png" href="assets/img/icono-servicios.png">
    <link href="css/iconos.css?v=45" rel="stylesheet">
    <link href="css/styles.css?v=45" rel="stylesheet">
    <link href="css/material3_tokens.css?v=41" rel="stylesheet">
    <link href="css/material3_components.css?v=41" rel="stylesheet">
    <link href="css/material3_responsive.css?v=45" rel="stylesheet">
</head>
<body class="login-page">
    <?php include __DIR__ . '/publico/encabezado.php'; ?>

    <section class="login-section">
        <div class="login-card md-card md-card--elevated">
            <div class="login-brand">
                <img src="assets/img/logo-kindo-claro.png?v=1" alt="Kindo" width="829" height="300">
            </div>

            <h2>Iniciar sesión</h2>
            <p class="muted login-description">
                Lo que necesitas, cuando lo necesitas.
            </p>

            <?php if (isset($_GET['error'])): ?>
                <div class="login-error" role="alert" data-focus-on-load>
                    Usuario o contraseña incorrectos.
                </div>
            <?php endif; ?>

            <form action="modulos/controladorLogin.php" method="POST" data-submit-loading>
                <div class="login-group">
                    <label for="usuario">Usuario</label>
                    <input
                        type="text"
                        name="usuario"
                        id="usuario"
                        required
                        maxlength="60"
                        autocomplete="username"
                    >
                </div>

                <div class="login-group">
                    <label for="pass">Contraseña</label>
                    <input
                        type="password"
                        name="pass"
                        id="pass"
                        required
                        maxlength="120"
                        autocomplete="current-password"
                    >
                </div>

                <div class="login-actions">
                    <button class="btn-rutea" type="submit" data-loading-label="Iniciando sesión">
                        <span class="ui-icon ui-icon-lock" aria-hidden="true"></span>
                        Iniciar sesión
                    </button>

                    <a class="btn btn-secondary" href="registro.php">Crear cuenta</a>
                </div>
            </form>
        </div>
    </section>

    <script src="js/scripts.js?v=45"></script>
    <script src="js/material3.js?v=42"></script>
</body>
</html>
