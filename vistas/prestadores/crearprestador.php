<?php
/**
 * Vista administrador: formulario para registrar prestadores.
 */
$controlador = new controladorprestador();
$controladorUsuario = new controladorusuario();
$usuarios = $controladorUsuario->prestadoresDisponibles();

if (isset($_POST['registrar'])) {
    $resultado = $controlador->crear(
        $_POST['id_usuario'],
        $_POST['nombre_comercial'],
        $_POST['especialidad'],
        $_POST['descripcion'],
        $_POST['direccion'],
        $_POST['disponibilidad'],
        $_POST['radio_cobertura'],
        $_POST['estado_verificacion'],
        $_POST['estado']
    );

    if ($resultado) {
        echo "
            <script>
                window.location.replace('?cargar=inicioprestador&mensaje=prestador-registrado');
            </script>";
    } else {
        echo "
            <script>
                alert('No se pudo registrar el prestador. Verifica los datos.');
            </script>";
    }
}
?>

<section class="form-panel">
    <div class="form-heading">
        <div>
            <div class="form-heading-title">
                <span class="heading-icon">
                    <span class="ui-icon ui-icon-providers"></span>
                </span>
                <h2>Registro de prestador</h2>
            </div>
            <p>Agrega la información del perfil profesional.</p>
        </div>

        <a class="btn-admin btn-admin-secondary" href="?cargar=inicioprestador">
            <span class="ui-icon ui-icon-arrow-left"></span>
            <span>Volver</span>
        </a>
    </div>

    <form action="" method="post" id="frmPrestador">
        <div class="form-grid">
            <div class="form-field">
                <label for="id_usuario">Cuenta de usuario:</label>
                <select class="admin-select" name="id_usuario" id="id_usuario" required>
                    <option value="">Seleccione una cuenta</option>
                    <?php while ($usuario = mysqli_fetch_assoc($usuarios)): ?>
                        <option value="<?php echo $usuario['id_usuario']; ?>">
                            <?php echo htmlspecialchars($usuario['nombre'] . ' (' . $usuario['usuario'] . ')'); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-field">
                <label for="nombre_comercial">Nombre comercial:</label>
                <input
                    class="admin-input"
                    type="text"
                    name="nombre_comercial"
                    id="nombre_comercial"
                    maxlength="140"
                    required
                >
            </div>

            <div class="form-field">
                <label for="especialidad">Especialidad:</label>
                <input
                    class="admin-input"
                    type="text"
                    name="especialidad"
                    id="especialidad"
                    maxlength="120"
                    required
                >
            </div>

            <div class="form-field">
                <label for="direccion">Dirección:</label>
                <input
                    class="admin-input"
                    type="text"
                    name="direccion"
                    id="direccion"
                    maxlength="220"
                >
            </div>

            <div class="form-field">
                <label for="disponibilidad">Disponibilidad:</label>
                <input
                    class="admin-input"
                    type="text"
                    name="disponibilidad"
                    id="disponibilidad"
                    maxlength="120"
                    placeholder="Ej. Lunes a sábado"
                >
            </div>

            <div class="form-field">
                <label for="radio_cobertura">Radio de cobertura:</label>
                <input
                    class="admin-input"
                    type="number"
                    name="radio_cobertura"
                    id="radio_cobertura"
                    min="1"
                    max="200"
                    value="15"
                >
            </div>

            <div class="form-field">
                <label for="estado_verificacion">Verificación:</label>
                <select class="admin-select" name="estado_verificacion" id="estado_verificacion">
                    <option value="pendiente">Pendiente</option>
                    <option value="verificado">Verificado</option>
                    <option value="rechazado">Rechazado</option>
                </select>
            </div>

            <div class="form-field">
                <label for="estado">Estado:</label>
                <select class="admin-select" name="estado" id="estado">
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>

            <div class="form-field form-field-full">
                <label for="descripcion">Descripción:</label>
                <textarea
                    class="admin-textarea"
                    name="descripcion"
                    id="descripcion"
                    maxlength="1000"
                ></textarea>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn-admin" type="submit" name="registrar">
                <span class="ui-icon ui-icon-save"></span>
                <span>Guardar prestador</span>
            </button>
        </div>
    </form>
</section>
