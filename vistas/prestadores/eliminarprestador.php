<?php
/** Vista administrador: elimina el prestador seleccionado. */
$controlador = new controladorprestador();
$idPrestador = filter_input(INPUT_GET, 'id_prestador', FILTER_VALIDATE_INT);

if ($idPrestador) {
    try {
        $controlador->eliminar($idPrestador);
    } catch (Throwable $e) {
        // Las relaciones con servicios pueden impedir la eliminación.
    }
}

echo "<script>window.location.replace('?cargar=inicioprestador');</script>";
exit;
?>
