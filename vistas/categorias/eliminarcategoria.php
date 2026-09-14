<?php
/** Vista administrador: elimina la categoría seleccionada. */
$controlador = new controladorcategoria();
$idCategoria = filter_input(INPUT_GET, 'id_categoria', FILTER_VALIDATE_INT);

if ($idCategoria) {
    try {
        $controlador->eliminar($idCategoria);
    } catch (Throwable $e) {
        // Si tiene servicios relacionados, la base de datos evita la eliminación.
    }
}

echo "<script>window.location.replace('?cargar=iniciocategoria');</script>";
exit;
?>
