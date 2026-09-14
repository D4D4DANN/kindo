<?php
/**
 * Clase conexion.
 * Se conserva la misma estructura de Rutea; únicamente cambia la base de datos.
 */
class conexion{
    private $host;
    private $user;
    private $pass;
    private $db;
    private $con;

    public function __construct(){
        $this->host = "localhost";
        $this->user = "root";
        $this->pass = "";
        $this->db = "kindo";

        $this->con = mysqli_connect($this->host, $this->user, $this->pass, $this->db);

        if($this->con){
            mysqli_select_db($this->con, $this->db);
            $this->con->set_charset("utf8mb4");
        } else{
            die("Error de conexion: " . mysqli_connect_error());
        }
    }

    public function consultaSimple($sql){
        $consulta = mysqli_query($this->con, $sql);
        if(!$consulta){
            die("Error en la consulta: " . mysqli_error($this->con));
        }
        return $consulta;
    }

    public function consultaRetorno($sql){
        $consulta = mysqli_query($this->con, $sql);
        if(!$consulta){
            die("Error en la consulta: " . mysqli_error($this->con));
        }
        return $consulta;
    }

    public function getConexion(){
        return $this->con;
    }
}
?>
