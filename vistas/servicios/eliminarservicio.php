<?php
/** Vista administrador: elimina el servicio seleccionado. */
$controlador = new controladorservicio();
$idServicio = filter_input(INPUT_GET, 'id_servicio', FILTER_VALIDATE_INT);

if ($idServicio) {
    try {
        $controlador->eliminar($idServicio);
    } catch (Throwable $e) {
        // La vista regresa al listado aunque el registro tenga relaciones activas.
    }
}

echo "<script>window.location.replace('?cargar=inicioservicio');</script>";
exit;
?>
