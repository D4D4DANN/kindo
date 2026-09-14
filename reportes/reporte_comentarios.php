<?php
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
    'Reporte de Comentarios',
    'Preguntas y comentarios realizados sobre los servicios'
);

$pdf->AddPage();
$con = new conexion();

$sql = "SELECT c.id_comentario,
               u.nombre AS cliente,
               s.nombre_servicio,
               p.nombre_comercial,
               c.comentario,
               c.estado,
               c.fecha_registro
        FROM comentarios c
        INNER JOIN usuarios u
            ON c.id_cliente = u.id_usuario
        INNER JOIN servicios s
            ON c.id_servicio = s.id_servicio
        INNER JOIN prestadores p
            ON s.id_prestador = p.id_prestador
        ORDER BY c.id_comentario DESC";

$resultado = $con->consultaRetorno($sql);

$headers = [
    'ID',
    'Cliente',
    'Servicio',
    'Prestador',
    'Comentario',
    'Estado',
    'Fecha'
];

$widths = [12, 35, 42, 42, 70, 24, 32];
$pdf->encabezadoTabla($headers, $widths);

$fill = false;

while ($row = mysqli_fetch_assoc($resultado)) {
    $pdf->filaTabla(
        [
            $row['id_comentario'],
            $row['cliente'],
            $row['nombre_servicio'],
            $row['nombre_comercial'],
            $row['comentario'],
            ucfirst($row['estado']),
            date('d/m/Y H:i', strtotime($row['fecha_registro']))
        ],
        $widths,
        [],
        $fill
    );

    $fill = !$fill;
}

$pdf->Output('I', 'reporte_comentarios.pdf');
?>
