<?php
/** Vista administrador: formulario para registrar categorías. */
$controlador = new controladorcategoria();

if (isset($_POST['registrar'])) {
    $resultado = $controlador->crear(
        $_POST['nombre_categoria'],
        $_POST['descripcion'],
        $_POST['icono'],
        $_POST['estado']
    );

    if ($resultado) {
        echo "
            <script>
                window.location.replace('?cargar=iniciocategoria&mensaje=categoria-registrada');
            </script>";
    }
}
?>

<section class="form-panel">
    <div class="form-heading">
        <div>
            <div class="form-heading-title">
                <span class="heading-icon">
                    <span class="ui-icon ui-icon-category"></span>
                </span>
                <h2>Registrar categoría</h2>
            </div>
            <p>Agrega una categoría para clasificar los servicios.</p>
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
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-field">
                <label for="icono">Icono:</label>
                <select class="admin-select" name="icono" id="icono">
                    <option value="electric">Electricidad</option>
                    <option value="plumbing">Plomería</option>
                    <option value="carpentry">Carpintería</option>
                    <option value="construction">Albañilería</option>
                    <option value="paint">Pintura</option>
                    <option value="technology">Tecnología</option>
                    <option value="services">Servicios</option>
                </select>
            </div>

            <div class="form-field form-field-full">
                <label for="descripcion">Descripción:</label>
                <textarea
                    class="admin-textarea"
                    name="descripcion"
                    id="descripcion"
                    maxlength="255"
                ></textarea>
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
                <span>Guardar categoría</span>
            </button>
        </div>
    </form>
</section>
