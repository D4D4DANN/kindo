<?php
/**
 * Registro público de clientes y prestadores.
 * Mantiene la lógica del proyecto: vista -> controlador -> clase.
 */
require_once __DIR__ . '/modulos/controlador.php';

$mensaje = '';
$tipoMensaje = '';

$controladorUsuario = new controladorusuario();
$controladorPrestador = new controladorprestador();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';
    $bandera = ($_POST['tipo'] ?? 'cliente') === 'prestador' ? 2 : 3;

    if ($nombre === '' || $correo === '' || $usuario === '' || $password === '') {
        $mensaje = 'Completa los campos obligatorios.';
        $tipoMensaje = 'error';
    } else if (strlen($password) < 8) {
        $mensaje = 'La contraseña debe tener al menos 8 caracteres.';
        $tipoMensaje = 'error';
    } else if ($controladorUsuario->existe($usuario, $correo)) {
        $mensaje = 'El usuario o correo ya está registrado.';
        $tipoMensaje = 'error';
    } else {
        $usuarioCreado = $controladorUsuario->crear(
            $nombre,
            $correo,
            $telefono,
            $usuario,
            $password,
            $bandera,
            'activo'
        );

        if ($usuarioCreado) {
            $idUsuario = $controladorUsuario->ultimoId();
            $prestadorCreado = true;

            if ($bandera === 2) {
                $nombreComercial = trim($_POST['nombre_comercial'] ?? '');
                $especialidad = trim($_POST['especialidad'] ?? '');

                if ($nombreComercial === '') {
                    $nombreComercial = $nombre;
                }

                if ($especialidad === '') {
                    $especialidad = 'Servicios generales';
                }

                $prestadorCreado = $controladorPrestador->crear(
                    $idUsuario,
                    $nombreComercial,
                    $especialidad,
                    '',
                    '',
                    '',
                    15,
                    'pendiente',
                    'activo'
                );
            }

            if ($prestadorCreado) {
                $mensaje = 'Cuenta creada correctamente. Ya puedes iniciar sesión.';
                $tipoMensaje = 'ok';
            } else {
                $controladorUsuario->eliminar($idUsuario);
                $mensaje = 'No se pudo crear el perfil de prestador. Verifica los datos.';
                $tipoMensaje = 'error';
            }
        } else {
            $mensaje = 'No se pudo crear la cuenta. Verifica los datos.';
            $tipoMensaje = 'error';
        }
    }
}

$raiz = '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro | Kindo</title>

    <link rel="icon" type="image/png" href="assets/img/icono-servicios.png">
    <link href="css/iconos.css?v=45" rel="stylesheet">
    <link href="css/styles.css?v=45" rel="stylesheet">
    <link href="css/material3_tokens.css?v=41" rel="stylesheet">
    <link href="css/material3_components.css?v=41" rel="stylesheet">
    <link href="css/material3_responsive.css?v=45" rel="stylesheet">
</head>
<body class="register-page">
    <?php include __DIR__ . '/publico/encabezado.php'; ?>

    <section class="login-section">
        <div class="login-card register-card md-card md-card--elevated">
            <div class="login-brand">
                <img src="assets/img/logo-kindo-claro.png?v=1" alt="Kindo" width="829" height="300">
            </div>

            <h2>Crear cuenta</h2>
            <p class="muted login-description">
                Lo que necesitas, cuando lo necesitas.
            </p>

            <?php if ($mensaje !== ''): ?>
                <div
                    class="<?php echo $tipoMensaje === 'ok' ? 'form-success' : 'form-notice'; ?>"
                    role="<?php echo $tipoMensaje === 'ok' ? 'status' : 'alert'; ?>"
                    data-focus-on-load
                >
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            <?php endif; ?>

            <form method="post" class="form-public" data-submit-loading>
                <label>
                    Nombre completo
                    <input id="registro-nombre" name="nombre" required maxlength="120" autocomplete="name">
                </label>

                <label>
                    Correo
                    <input id="registro-correo" type="email" name="correo" required maxlength="150" autocomplete="email">
                </label>

                <label>
                    Teléfono
                    <input id="registro-telefono" type="tel" inputmode="tel" name="telefono" maxlength="20" autocomplete="tel">
                </label>

                <label>
                    Usuario
                    <input id="registro-usuario" name="usuario" required maxlength="60" autocomplete="username">
                </label>

                <label>
                    Contraseña
                    <input
                        id="registro-password"
                        type="password"
                        name="password"
                        required
                        minlength="8"
                        maxlength="120"
                        autocomplete="new-password"
                        aria-describedby="registro-password-help"
                    >
                    <small id="registro-password-help" class="md-supporting-text">
                        Usa al menos 8 caracteres.
                    </small>
                </label>

                <label>
                    Tipo de cuenta
                    <select name="tipo" id="tipoCuenta">
                        <option value="cliente">Cliente</option>
                        <option value="prestador">Prestador</option>
                    </select>
                </label>

                <div id="camposPrestador" class="provider-register-fields" hidden>
                    <label>
                        Nombre comercial
                        <input id="registro-negocio" name="nombre_comercial" maxlength="140" autocomplete="organization">
                    </label>

                    <label>
                        Especialidad
                        <input
                            id="registro-especialidad"
                            name="especialidad"
                            maxlength="120"
                            autocomplete="organization-title"
                            placeholder="Ej. Electricidad"
                        >
                    </label>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit" data-loading-label="Creando cuenta">
                        <span class="ui-icon ui-icon-user" aria-hidden="true"></span>
                        Crear cuenta
                    </button>
                    <a class="btn btn-secondary" href="login.php">Ya tengo cuenta</a>
                </div>
            </form>
        </div>
    </section>

    <script src="js/scripts.js?v=45"></script>
    <script src="js/material3.js?v=42"></script>
</body>
</html>
