<?php
/** Vista administrador: formulario para editar servicios. */
$controlador = new controladorservicio();
$idServicio = filter_input(INPUT_GET, 'id_servicio', FILTER_VALIDATE_INT);
$row = $idServicio ? $controlador->consultar($idServicio) : false;

if (!$row) {
    echo "<script>window.location.replace('?cargar=inicioservicio');</script>";
    exit;
}

$controladorPrestador = new controladorprestador();
$controladorCategoria = new controladorcategoria();
$prestadores = $controladorPrestador->index();
$categorias = $controladorCategoria->activas();

if (isset($_POST['registrar'])) {
    $resultado = $controlador->editar(
        $idServicio,
        $_POST['id_prestador'],
        $_POST['id_categoria'],
        $_POST['nombre_servicio'],
        $_POST['descripcion'],
        $_POST['precio_base'],
        $_POST['modalidad'],
        $_POST['tiempo_estimado'],
        $_POST['estado']
    );

    if ($resultado) {
        echo "
            <script>
                window.location.replace('?cargar=inicioservicio&mensaje=servicio-modificado');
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
                <h2>Editar servicio</h2>
            </div>
            <p>Actualiza la información del servicio seleccionado.</p>
        </div>

        <a class="btn-admin btn-admin-secondary" href="?cargar=inicioservicio">
            <span class="ui-icon ui-icon-arrow-left"></span>
            <span>Volver</span>
        </a>
    </div>

    <form method="post">
        <div class="form-grid">
            <div class="form-field">
                <label for="id_prestador">Prestador:</label>
                <select class="admin-select" name="id_prestador" id="id_prestador" required>
                    <?php while ($prestador = mysqli_fetch_assoc($prestadores)): ?>
                        <option
                            value="<?php echo $prestador['id_prestador']; ?>"
                            <?php echo $row['id_prestador'] == $prestador['id_prestador'] ? 'selected' : ''; ?>
                        >
                            <?php echo htmlspecialchars($prestador['nombre_comercial']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-field">
                <label for="id_categoria">Categoría:</label>
                <select class="admin-select" name="id_categoria" id="id_categoria" required>
                    <?php while ($categoria = mysqli_fetch_assoc($categorias)): ?>
                        <option
                            value="<?php echo $categoria['id_categoria']; ?>"
                            <?php echo $row['id_categoria'] == $categoria['id_categoria'] ? 'selected' : ''; ?>
                        >
                            <?php echo htmlspecialchars($categoria['nombre_categoria']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-field">
                <label for="nombre_servicio">Nombre del servicio:</label>
                <input
                    class="admin-input"
                    type="text"
                    name="nombre_servicio"
                    id="nombre_servicio"
                    value="<?php echo htmlspecialchars($row['nombre_servicio']); ?>"
                    required
                >
            </div>

            <div class="form-field">
                <label for="precio_base">Precio base:</label>
                <input
                    class="admin-input"
                    type="number"
                    name="precio_base"
                    id="precio_base"
                    min="0"
                    step="0.01"
                    value="<?php echo htmlspecialchars($row['precio_base']); ?>"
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
                <label for="modalidad">Modalidad:</label>
                <select class="admin-select" name="modalidad" id="modalidad">
                    <?php
                        $modalidades = [
                            'por_servicio' => 'Por servicio',
                            'por_hora' => 'Por hora',
                            'por_proyecto' => 'Por proyecto',
                            'cotizacion' => 'Cotización'
                        ];
                    ?>
                    <?php foreach ($modalidades as $valor => $texto): ?>
                        <option
                            value="<?php echo $valor; ?>"
                            <?php echo $row['modalidad'] === $valor ? 'selected' : ''; ?>
                        >
                            <?php echo $texto; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-field">
                <label for="tiempo_estimado">Tiempo estimado:</label>
                <input
                    class="admin-input"
                    type="text"
                    name="tiempo_estimado"
                    id="tiempo_estimado"
                    value="<?php echo htmlspecialchars($row['tiempo_estimado']); ?>"
                    placeholder="Ej. 1 a 3 horas"
                >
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
