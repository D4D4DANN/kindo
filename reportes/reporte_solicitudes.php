<?php
/** Reporte PDF: Reporte de Solicitudes. */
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
    'Reporte de Solicitudes',
    'Solicitudes generadas por los clientes'
);
$pdf->AddPage();

$con = new conexion();
$sql = "SELECT so.id_solicitud,
       u.nombre AS cliente,
       s.nombre_servicio,
       p.nombre_comercial,
       so.presupuesto,
       so.estado,
       so.fecha_registro
FROM solicitudes so
INNER JOIN usuarios u
    ON so.id_cliente = u.id_usuario
INNER JOIN servicios s
    ON so.id_servicio = s.id_servicio
INNER JOIN prestadores p
    ON s.id_prestador = p.id_prestador
ORDER BY so.id_solicitud";
$resultado = $con->consultaRetorno($sql);

$headers = ['ID', 'Cliente', 'Servicio', 'Prestador', 'Presupuesto', 'Estado', 'Fecha'];
$widths = [12, 38, 47, 47, 28, 30, 26];
$pdf->encabezadoTabla($headers, $widths);

$fill = false;

while ($row = mysqli_fetch_assoc($resultado)) {
    $pdf->filaTabla(
        [
            $row['id_solicitud'],
            $row['cliente'],
            $row['nombre_servicio'],
            $row['nombre_comercial'],
            $row['presupuesto'] !== null ? '$' . number_format((float)$row['presupuesto'], 2) : 'Abierto',
            ucfirst(str_replace('_', ' ', $row['estado'])),
            date('d/m/Y', strtotime($row['fecha_registro']))
        ],
        $widths,
        [],
        $fill
    );

    $fill = !$fill;
}

$pdf->Output('I', 'reporte_solicitudes.pdf');
?>
