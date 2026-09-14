<?php
/** Reporte PDF: Reporte de Usuarios. */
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
    'Reporte de Usuarios',
    'Cuentas y perfiles de acceso'
);
$pdf->AddPage();

$con = new conexion();
$sql = "SELECT id_usuario,
       nombre,
       correo,
       telefono,
       usuario,
       bandera,
       estado
FROM usuarios
ORDER BY id_usuario";
$resultado = $con->consultaRetorno($sql);

$headers = ['ID', 'Nombre', 'Correo', 'Teléfono', 'Usuario', 'Perfil', 'Estado'];
$widths = [12, 46, 58, 28, 32, 28, 22];
$pdf->encabezadoTabla($headers, $widths);

$fill = false;

while ($row = mysqli_fetch_assoc($resultado)) {
    $pdf->filaTabla(
        [
            $row['id_usuario'],
            $row['nombre'],
            $row['correo'],
            $row['telefono'],
            $row['usuario'],
            ($row['bandera'] == 1 ? 'Administrador' : ($row['bandera'] == 2 ? 'Prestador' : 'Cliente')),
            ucfirst($row['estado'])
        ],
        $widths,
        [],
        $fill
    );

    $fill = !$fill;
}

$pdf->Output('I', 'reporte_usuarios.pdf');
?>
