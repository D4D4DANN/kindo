<?php
/** Reporte PDF: Reporte de Prestadores. */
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
    'Reporte de Prestadores',
    'Perfiles profesionales registrados'
);
$pdf->AddPage();

$con = new conexion();
$sql = "SELECT p.id_prestador,
       p.nombre_comercial,
       p.especialidad,
       u.telefono,
       p.disponibilidad,
       p.estado_verificacion,
       p.estado
FROM prestadores p
INNER JOIN usuarios u
    ON p.id_usuario = u.id_usuario
ORDER BY p.id_prestador";
$resultado = $con->consultaRetorno($sql);

$headers = ['ID', 'Prestador', 'Especialidad', 'Teléfono', 'Disponibilidad', 'Verificación', 'Estado'];
$widths = [12, 48, 36, 28, 50, 30, 22];
$pdf->encabezadoTabla($headers, $widths);

$fill = false;

while ($row = mysqli_fetch_assoc($resultado)) {
    $pdf->filaTabla(
        [
            $row['id_prestador'],
            $row['nombre_comercial'],
            $row['especialidad'],
            $row['telefono'],
            $row['disponibilidad'],
            ucfirst($row['estado_verificacion']),
            ucfirst($row['estado'])
        ],
        $widths,
        [],
        $fill
    );

    $fill = !$fill;
}

$pdf->Output('I', 'reporte_prestadores.pdf');
?>
