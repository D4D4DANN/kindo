<?php
/** Vista administrador: elimina un usuario, excepto la cuenta actualmente conectada. */
$controlador = new controladorusuario();
$idUsuario = filter_input(INPUT_GET, 'id_usuario', FILTER_VALIDATE_INT);
$idSesion = (int)($_SESSION['id_usuario'] ?? 0);

if ($idUsuario && $idUsuario != $idSesion) {
    try {
        $controlador->eliminar($idUsuario);
    } catch (Throwable $e) {
        // Las relaciones existentes pueden impedir la eliminación.
    }
}

echo "<script>window.location.replace('?cargar=iniciousuario');</script>";
exit;
?>
