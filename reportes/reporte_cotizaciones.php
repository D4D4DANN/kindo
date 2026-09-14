<?php
/** Reporte PDF: Reporte de Cotizaciones. */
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
    'Reporte de Cotizaciones',
    'Propuestas enviadas por prestadores'
);
$pdf->AddPage();

$con = new conexion();
$sql = "SELECT c.id_cotizacion,
       u.nombre AS cliente,
       p.nombre_comercial,
       s.nombre_servicio,
       c.monto,
       c.tiempo_estimado,
       c.estado
FROM cotizaciones c
INNER JOIN solicitudes so
    ON c.id_solicitud = so.id_solicitud
INNER JOIN usuarios u
    ON so.id_cliente = u.id_usuario
INNER JOIN servicios s
    ON so.id_servicio = s.id_servicio
INNER JOIN prestadores p
    ON c.id_prestador = p.id_prestador
ORDER BY c.id_cotizacion";
$resultado = $con->consultaRetorno($sql);

$headers = ['ID', 'Cliente', 'Prestador', 'Servicio', 'Monto', 'Tiempo', 'Estado'];
$widths = [12, 38, 48, 48, 26, 32, 25];
$pdf->encabezadoTabla($headers, $widths);

$fill = false;

while ($row = mysqli_fetch_assoc($resultado)) {
    $pdf->filaTabla(
        [
            $row['id_cotizacion'],
            $row['cliente'],
            $row['nombre_comercial'],
            $row['nombre_servicio'],
            '$' . number_format((float)$row['monto'], 2),
            $row['tiempo_estimado'],
            ucfirst($row['estado'])
        ],
        $widths,
        [],
        $fill
    );

    $fill = !$fill;
}

$pdf->Output('I', 'reporte_cotizaciones.pdf');
?>
