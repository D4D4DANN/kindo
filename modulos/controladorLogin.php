<?php
/**
 * Controlador de login: recibe credenciales y redirige según el tipo de usuario.
 * Mantiene la misma lógica utilizada en Rutea.
 */
require_once __DIR__ . '/../clases/login.php';

session_start();

$usuario = $_POST['usuario'] ?? '';
$pass = $_POST['pass'] ?? '';

$login = new Login($usuario, $pass);

if ($login->validar()){
    if ($_SESSION['validada'] == 1 && $_SESSION['bandera'] == 1){
        header("Location: ../index2.php");
        exit;
    } else if ($_SESSION['validada'] == 1 && $_SESSION['bandera'] == 2){
        header("Location: ../index3.php");
        exit;
    } else if ($_SESSION['validada'] == 1 && $_SESSION['bandera'] == 3){
        header("Location: ../index4.php");
        exit;
    } else {
        header("Location: ../index.php");
        exit;
    }
} else {
    header("Location: ../login.php?error=1");
    exit;
}
?>
