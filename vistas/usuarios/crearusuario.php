<?php
/** Vista administrador: formulario para registrar usuarios. */
$controlador = new controladorusuario();

if (isset($_POST['registrar'])) {
    $resultado = $controlador->crear(
        $_POST['nombre'],
        $_POST['correo'],
        $_POST['telefono'],
        $_POST['usuario'],
        $_POST['password'],
        $_POST['bandera'],
        $_POST['estado']
    );

    if ($resultado) {
        echo "
            <script>
                window.location.replace('?cargar=iniciousuario&mensaje=usuario-registrado');
            </script>";
    }
}
?>

<section class="form-panel">
    <div class="form-heading">
        <div>
            <div class="form-heading-title">
                <span class="heading-icon">
                    <span class="ui-icon ui-icon-users"></span>
                </span>
                <h2>Registrar usuario</h2>
            </div>
            <p>El perfil determina a qué panel será dirigido al iniciar sesión.</p>
        </div>

        <a class="btn-admin btn-admin-secondary" href="?cargar=iniciousuario">
            <span class="ui-icon ui-icon-arrow-left"></span>
            <span>Volver</span>
        </a>
    </div>

    <form method="post" data-submit-loading>
        <div class="form-grid">
            <div class="form-field">
                <label for="nombre">Nombre:</label>
                <input class="admin-input" type="text" name="nombre" id="nombre" required autocomplete="name">
            </div>

            <div class="form-field">
                <label for="correo">Correo:</label>
                <input class="admin-input" type="email" name="correo" id="correo" required autocomplete="email">
            </div>

            <div class="form-field">
                <label for="telefono">Teléfono:</label>
                <input class="admin-input" type="tel" inputmode="tel" name="telefono" id="telefono" maxlength="20" autocomplete="tel">
            </div>

            <div class="form-field">
                <label for="usuario">Usuario:</label>
                <input class="admin-input" type="text" name="usuario" id="usuario" required autocomplete="username">
            </div>

            <div class="form-field">
                <label for="password">Contraseña:</label>
                <input class="admin-input" type="password" name="password" id="password" required minlength="8" autocomplete="new-password">
            </div>

            <div class="form-field">
                <label for="bandera">Perfil:</label>
                <select class="admin-select" name="bandera" id="bandera">
                    <option value="1">Administrador</option>
                    <option value="2">Prestador</option>
                    <option value="3" selected>Cliente</option>
                </select>
            </div>

            <div class="form-field">
                <label for="estado">Estado:</label>
                <select class="admin-select" name="estado" id="estado">
                    <option value="activo" selected>Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn-admin" type="submit" name="registrar" data-loading-label="Guardando usuario">
                <span class="ui-icon ui-icon-save"></span>
                <span>Guardar usuario</span>
            </button>
        </div>
    </form>
</section>
