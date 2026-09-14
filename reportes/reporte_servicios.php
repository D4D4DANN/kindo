<?php
/** Reporte PDF: Reporte de Servicios. */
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
    'L',
    'Reporte de Servicios',
    'Catálogo de servicios publicados'
);
$pdf->AddPage();

$con = new conexion();
$sql = "SELECT s.id_servicio,
       s.nombre_servicio,
       c.nombre_categoria,
       p.nombre_comercial,
       s.precio_base,
       s.modalidad,
       s.estado
FROM servicios s
INNER JOIN categorias c
    ON s.id_categoria = c.id_categoria
INNER JOIN prestadores p
    ON s.id_prestador = p.id_prestador
ORDER BY s.id_servicio";
$resultado = $con->consultaRetorno($sql);

$headers = ['ID', 'Servicio', 'Categoría', 'Prestador', 'Precio', 'Modalidad', 'Estado'];
$widths = [12, 52, 34, 50, 25, 32, 22];
$pdf->encabezadoTabla($headers, $widths);

$fill = false;

while ($row = mysqli_fetch_assoc($resultado)) {
    $pdf->filaTabla(
        [
            $row['id_servicio'],
            $row['nombre_servicio'],
            $row['nombre_categoria'],
            $row['nombre_comercial'],
            '$' . number_format((float)$row['precio_base'], 2),
            ucfirst(str_replace('_', ' ', $row['modalidad'])),
            ucfirst($row['estado'])
        ],
        $widths,
        [],
        $fill
    );

    $fill = !$fill;
}

$pdf->Output('I', 'reporte_servicios.pdf');
?>
