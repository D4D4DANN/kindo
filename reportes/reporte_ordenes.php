<?php
/** Reporte PDF: Reporte de Órdenes. */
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
    'Reporte de Órdenes',
    'Órdenes de servicio registradas'
);
$pdf->AddPage();

$con = new conexion();
$sql = "SELECT o.id_orden,
       u.nombre AS cliente,
       p.nombre_comercial,
       s.nombre_servicio,
       o.total,
       o.estado,
       o.fecha_registro
FROM ordenes o
INNER JOIN cotizaciones c
    ON o.id_cotizacion = c.id_cotizacion
INNER JOIN solicitudes so
    ON c.id_solicitud = so.id_solicitud
INNER JOIN usuarios u
    ON so.id_cliente = u.id_usuario
INNER JOIN servicios s
    ON so.id_servicio = s.id_servicio
INNER JOIN prestadores p
    ON c.id_prestador = p.id_prestador
ORDER BY o.id_orden";
$resultado = $con->consultaRetorno($sql);

$headers = ['ID', 'Cliente', 'Prestador', 'Servicio', 'Total', 'Estado', 'Fecha'];
$widths = [12, 40, 50, 50, 26, 30, 26];
$pdf->encabezadoTabla($headers, $widths);

$fill = false;

while ($row = mysqli_fetch_assoc($resultado)) {
    $pdf->filaTabla(
        [
            $row['id_orden'],
            $row['cliente'],
            $row['nombre_comercial'],
            $row['nombre_servicio'],
            '$' . number_format((float)$row['total'], 2),
            ucfirst(str_replace('_', ' ', $row['estado'])),
            date('d/m/Y', strtotime($row['fecha_registro']))
        ],
        $widths,
        [],
        $fill
    );

    $fill = !$fill;
}

$pdf->Output('I', 'reporte_ordenes.pdf');
?>
