<?php
/**
 * Login de Servicios Ocosingo.
 * Mantiene la lógica de Rutea: usuario + contraseña, bandera y sesión.
 */
require_once __DIR__ . '/conexion.php';

class Login {
    private $user;
    private $pass;
    private $con;

    public function __construct($user, $pass){
        $this->user = $user;
        $this->pass = $pass;
        $this->con = new conexion();
    }

    public function validar(){
        $cn = $this->con->getConexion();
        $usuario = mysqli_real_escape_string($cn, trim($this->user));
        $password = mysqli_real_escape_string($cn, $this->pass);

        $sql = "SELECT id_usuario, nombre, correo, telefono, bandera, usuario, password, estado
                FROM usuarios
                WHERE usuario = '$usuario'
                AND password = '$password'
                AND estado = 'activo'
                LIMIT 1";

        $resultado = $this->con->consultaRetorno($sql);

        if($fila = mysqli_fetch_assoc($resultado)){
            $_SESSION['id_usuario'] = $fila['id_usuario'];
            $_SESSION['nombre'] = $fila['nombre'];
            $_SESSION['correo'] = $fila['correo'];
            $_SESSION['telefono'] = $fila['telefono'];
            $_SESSION['password'] = $fila['password'];
            $_SESSION['bandera'] = (int)$fila['bandera'];
            $_SESSION['user'] = $fila['usuario'];
            $_SESSION['estado'] = $fila['estado'];
            $_SESSION['validada'] = 1;
            return true;
        }
        return false;
    }
}
?>
