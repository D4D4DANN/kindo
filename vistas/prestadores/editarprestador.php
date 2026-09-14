<?php
/** Vista administrador: formulario para editar prestadores. */
$controlador = new controladorprestador();
$idPrestador = filter_input(INPUT_GET, 'id_prestador', FILTER_VALIDATE_INT);
$row = $idPrestador ? $controlador->consultar($idPrestador) : false;

if (!$row) {
    echo "<script>window.location.replace('?cargar=inicioprestador');</script>";
    exit;
}

if (isset($_POST['registrar'])) {
    $resultado = $controlador->editar(
        $idPrestador,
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
                window.location.replace('?cargar=inicioprestador&mensaje=prestador-modificado');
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
                <h2>Editar prestador</h2>
            </div>
            <p>
                <?php echo htmlspecialchars($row['nombre']); ?> ·
                <?php echo htmlspecialchars($row['correo']); ?>
            </p>
        </div>

        <a class="btn-admin btn-admin-secondary" href="?cargar=inicioprestador">
            <span class="ui-icon ui-icon-arrow-left"></span>
            <span>Volver</span>
        </a>
    </div>

    <form method="post">
        <div class="form-grid">
            <div class="form-field">
                <label for="nombre_comercial">Nombre comercial:</label>
                <input
                    class="admin-input"
                    type="text"
                    name="nombre_comercial"
                    id="nombre_comercial"
                    value="<?php echo htmlspecialchars($row['nombre_comercial']); ?>"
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
                    value="<?php echo htmlspecialchars($row['especialidad']); ?>"
                    required
                >
            </div>

            <div class="form-field form-field-full">
                <label for="descripcion">Descripción:</label>
                <textarea class="admin-textarea" name="descripcion" id="descripcion"><?php
                    echo htmlspecialchars($row['descripcion']);
                ?></textarea>
            </div>

            <div class="form-field">
                <label for="direccion">Dirección:</label>
                <input
                    class="admin-input"
                    type="text"
                    name="direccion"
                    id="direccion"
                    value="<?php echo htmlspecialchars($row['direccion']); ?>"
                >
            </div>

            <div class="form-field">
                <label for="disponibilidad">Disponibilidad:</label>
                <input
                    class="admin-input"
                    type="text"
                    name="disponibilidad"
                    id="disponibilidad"
                    value="<?php echo htmlspecialchars($row['disponibilidad']); ?>"
                >
            </div>

            <div class="form-field">
                <label for="radio_cobertura">Radio de cobertura (km):</label>
                <input
                    class="admin-input"
                    type="number"
                    name="radio_cobertura"
                    id="radio_cobertura"
                    min="1"
                    value="<?php echo (int)$row['radio_cobertura']; ?>"
                >
            </div>

            <div class="form-field">
                <label for="estado_verificacion">Verificación:</label>
                <select class="admin-select" name="estado_verificacion" id="estado_verificacion">
                    <?php foreach (['pendiente', 'verificado', 'rechazado'] as $estadoVerificacion): ?>
                        <option
                            value="<?php echo $estadoVerificacion; ?>"
                            <?php echo $row['estado_verificacion'] === $estadoVerificacion ? 'selected' : ''; ?>
                        >
                            <?php echo ucfirst($estadoVerificacion); ?>
                        </option>
                    <?php endforeach; ?>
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
            <button class="btn-admin" type="submit" name="registrar">
                <span class="ui-icon ui-icon-save"></span>
                <span>Guardar cambios</span>
            </button>
        </div>
    </form>
</section>
