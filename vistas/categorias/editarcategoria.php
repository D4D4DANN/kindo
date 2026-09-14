<?php
/** Vista administrador: formulario para editar categorías. */
$controlador = new controladorcategoria();
$idCategoria = filter_input(INPUT_GET, 'id_categoria', FILTER_VALIDATE_INT);
$row = $idCategoria ? $controlador->consultar($idCategoria) : false;

if (!$row) {
    echo "<script>window.location.replace('?cargar=iniciocategoria');</script>";
    exit;
}

if (isset($_POST['registrar'])) {
    $resultado = $controlador->editar(
        $idCategoria,
        $_POST['nombre_categoria'],
        $_POST['descripcion'],
        $_POST['icono'],
        $_POST['estado']
    );

    if ($resultado) {
        echo "
            <script>
                window.location.replace('?cargar=iniciocategoria&mensaje=categoria-modificada');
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
                <h2>Editar categoría</h2>
            </div>
            <p>Actualiza la información de la categoría seleccionada.</p>
        </div>

        <a class="btn-admin btn-admin-secondary" href="?cargar=iniciocategoria">
            <span class="ui-icon ui-icon-arrow-left"></span>
            <span>Volver</span>
        </a>
    </div>

    <form method="post">
        <div class="form-grid">
            <div class="form-field">
                <label for="nombre_categoria">Nombre:</label>
                <input
                    class="admin-input"
                    type="text"
                    name="nombre_categoria"
                    id="nombre_categoria"
                    value="<?php echo htmlspecialchars($row['nombre_categoria']); ?>"
                    required
                >
            </div>

            <div class="form-field">
                <label for="icono">Icono:</label>
                <select class="admin-select" name="icono" id="icono">
                    <?php
                        $iconos = [
                            'electric' => 'Electricidad',
                            'plumbing' => 'Plomería',
                            'carpentry' => 'Carpintería',
                            'construction' => 'Albañilería',
                            'paint' => 'Pintura',
                            'technology' => 'Tecnología',
                            'services' => 'Servicios'
                        ];
                    ?>
                    <?php foreach ($iconos as $valor => $texto): ?>
                        <option
                            value="<?php echo $valor; ?>"
                            <?php echo $row['icono'] === $valor ? 'selected' : ''; ?>
                        >
                            <?php echo $texto; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-field form-field-full">
                <label for="descripcion">Descripción:</label>
                <textarea class="admin-textarea" name="descripcion" id="descripcion"><?php
                    echo htmlspecialchars($row['descripcion']);
                ?></textarea>
            </div>

            <div class="form-field">
                <label for="estado">Estado:</label>
                <select class="admin-select" name="estado" id="estado">
                    <option value="activo" <?php echo $row['estado'] === 'activo' ? 'selected' : ''; ?>>
                        Activo
                    </option>
                    <option value="inactivo" <?php echo $row['estado'] === 'inactivo' ? 'selected' : ''; ?>>
                        Inactivo
                    </option>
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
