<?php
/** Vista administrador: formulario para registrar servicios. */
$controlador = new controladorservicio();
$controladorPrestador = new controladorprestador();
$controladorCategoria = new controladorcategoria();

$prestadores = $controladorPrestador->index();
$categorias = $controladorCategoria->activas();

if (isset($_POST['registrar'])) {
    $resultado = $controlador->crear(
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
                window.location.replace('?cargar=inicioservicio&mensaje=servicio-registrado');
            </script>";
    }
}
?>

<section class="form-panel">
    <div class="form-heading">
        <div>
            <div class="form-heading-title">
                <span class="heading-icon">
                    <span class="ui-icon ui-icon-services"></span>
                </span>
                <h2>Registrar servicio</h2>
            </div>
            <p>Agrega un servicio al catálogo público.</p>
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
                        <option value="<?php echo $prestador['id_prestador']; ?>">
                            <?php echo htmlspecialchars($prestador['nombre_comercial']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-field">
                <label for="id_categoria">Categoría:</label>
                <select class="admin-select" name="id_categoria" id="id_categoria" required>
                    <?php while ($categoria = mysqli_fetch_assoc($categorias)): ?>
                        <option value="<?php echo $categoria['id_categoria']; ?>">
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
                    maxlength="140"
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
                    required
                >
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

            <div class="form-field">
                <label for="modalidad">Modalidad:</label>
                <select class="admin-select" name="modalidad" id="modalidad">
                    <option value="por_servicio">Por servicio</option>
                    <option value="por_hora">Por hora</option>
                    <option value="por_proyecto">Por proyecto</option>
                    <option value="cotizacion">Cotización</option>
                </select>
            </div>

            <div class="form-field">
                <label for="tiempo_estimado">Tiempo estimado:</label>
                <input
                    class="admin-input"
                    type="text"
                    name="tiempo_estimado"
                    id="tiempo_estimado"
                    maxlength="100"
                    placeholder="Ej. 1 a 3 horas"
                >
            </div>

            <div class="form-field">
                <label for="estado">Estado:</label>
                <select class="admin-select" name="estado" id="estado">
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn-admin" type="submit" name="registrar">
                <span class="ui-icon ui-icon-save"></span>
                <span>Guardar servicio</span>
            </button>
        </div>
    </form>
</section>
