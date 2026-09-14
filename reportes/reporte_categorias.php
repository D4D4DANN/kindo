<?php
/** Reporte PDF: Reporte de Categorías. */
session_start();

if (
    !isset($_SESSION['validada'])
    || $_SESSION['validada'] != 1
    || (int)($_SESSION['bandera'] ?? 0) !== 1
) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/reporte_base.php';
define('APP_PATH', dirname(__DIR__));
require_once APP_PATH . '/clases/conexion.php';

$pdf = new ServiciosPDF(
    'P',
    'Reporte de Categorías',
    'Clasificación de servicios'
);
$pdf->AddPage();

$con = new conexion();
$sql = "SELECT id_categoria,
       nombre_categoria,
       descripcion,
       estado
FROM categorias
ORDER BY id_categoria";
$resultado = $con->consultaRetorno($sql);

$headers = ['ID', 'Categoría', 'Descripción', 'Estado'];
$widths = [15, 45, 100, 26];
$pdf->encabezadoTabla($headers, $widths);

$fill = false;

while ($row = mysqli_fetch_assoc($resultado)) {
    $pdf->filaTabla(
        [
            $row['id_categoria'],
            $row['nombre_categoria'],
            $row['descripcion'],
            ucfirst($row['estado'])
        ],
        $widths,
        [],
        $fill
    );

    $fill = !$fill;
}

$pdf->Output('I', 'reporte_categorias.pdf');
?>
