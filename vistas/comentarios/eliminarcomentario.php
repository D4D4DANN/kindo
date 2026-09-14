<?php
/** Elimina un comentario y regresa al listado. */
$controlador = new controladorcomentario();
$id_comentario = isset($_GET['id_comentario']) ? (int)$_GET['id_comentario'] : 0;

if ($id_comentario > 0) {
    $controlador->eliminar($id_comentario);
}

echo "<script>window.location.href='index2.php?cargar=iniciocomentario';</script>";
?>
