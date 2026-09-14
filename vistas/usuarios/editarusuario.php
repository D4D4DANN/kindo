<?php
/** Vista administrador: formulario para editar usuarios. */
$controlador = new controladorusuario();
$idUsuario = filter_input(INPUT_GET, 'id_usuario', FILTER_VALIDATE_INT);
$row = $idUsuario ? $controlador->consultar($idUsuario) : false;

if (!$row) {
    echo "<script>window.location.replace('?cargar=iniciousuario');</script>";
    exit;
}

if (isset($_POST['registrar'])) {
    $resultado = $controlador->editar(
        $idUsuario,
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
                window.location.replace('?cargar=iniciousuario&mensaje=usuario-modificado');
            </script>";
    }
}
?>

<section class="form-panel">
    <div class="form-heading">
        <div>
            <div class="form-heading-title">
                <span class="heading-icon">
                    <span class="ui-icon ui-icon-edit"></span>
                </span>
                <h2>Editar usuario</h2>
            </div>
            <p>Actualiza los datos y el perfil de acceso del usuario.</p>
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
                <input
                    class="admin-input"
                    type="text"
                    name="nombre"
                    id="nombre"
                    autocomplete="name"
                    value="<?php echo htmlspecialchars($row['nombre']); ?>"
                    required
                >
            </div>

            <div class="form-field">
                <label for="correo">Correo:</label>
                <input
                    class="admin-input"
                    type="email"
                    name="correo"
                    id="correo"
                    autocomplete="email"
                    value="<?php echo htmlspecialchars($row['correo']); ?>"
                    required
                >
            </div>

            <div class="form-field">
                <label for="telefono">Teléfono:</label>
                <input
                    class="admin-input"
                    type="tel"
                    inputmode="tel"
                    name="telefono"
                    id="telefono"
                    autocomplete="tel"
                    value="<?php echo htmlspecialchars($row['telefono']); ?>"
                >
            </div>

            <div class="form-field">
                <label for="usuario">Usuario:</label>
                <input
                    class="admin-input"
                    type="text"
                    name="usuario"
                    id="usuario"
                    autocomplete="username"
                    value="<?php echo htmlspecialchars($row['usuario']); ?>"
                    required
                >
            </div>

            <div class="form-field">
                <label for="password">Contraseña:</label>
                <input
                    class="admin-input"
                    type="password"
                    name="password"
                    id="password"
                    autocomplete="new-password"
                    value="<?php echo htmlspecialchars($row['password']); ?>"
                    required
                >
            </div>

            <div class="form-field">
                <label for="bandera">Perfil:</label>
                <select class="admin-select" name="bandera" id="bandera">
                    <option value="1" <?php echo $row['bandera'] == 1 ? 'selected' : ''; ?>>Administrador</option>
                    <option value="2" <?php echo $row['bandera'] == 2 ? 'selected' : ''; ?>>Prestador</option>
                    <option value="3" <?php echo $row['bandera'] == 3 ? 'selected' : ''; ?>>Cliente</option>
                </select>
            </div>

            <div class="form-field">
                <label for="estado">Estado:</label>
                <select class="admin-select" name="estado" id="estado">
                    <option value="activo" <?php echo $row['estado'] === 'activo' ? 'selected' : ''; ?>>Activo</option>
                    <option value="inactivo" <?php echo $row['estado'] === 'inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn-admin" type="submit" name="registrar" data-loading-label="Guardando cambios">
                <span class="ui-icon ui-icon-save"></span>
                <span>Guardar cambios</span>
            </button>
        </div>
    </form>
</section>
