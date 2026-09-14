<?php
/** Clase usuarios: administra las cuentas y sus perfiles de acceso. */
require_once __DIR__ . '/conexion.php';

class usuarios{
    private $id_usuario;
    private $nombre;
    private $correo;
    private $telefono;
    private $usuario;
    private $password;
    private $bandera;
    private $estado;
    private $fecha_registro;
    private $con;

    public function __construct(){
        $this->con = new conexion();
    }

    public function set($atributo, $contenido){
        $this->$atributo = $contenido;
    }

    public function get($atributo){
        return $this->$atributo;
    }

    private function escapar($valor){
        return mysqli_real_escape_string(
            $this->con->getConexion(),
            (string)$valor
        );
    }

    public function listar(){
        $sql = "SELECT id_usuario, nombre, correo, telefono, usuario,
                       password, bandera, estado, fecha_registro
                FROM usuarios
                ORDER BY id_usuario ASC";

        return $this->con->consultaRetorno($sql);
    }


    /** Revisa si ya existe un usuario o correo registrado. */
    public function existe($usuario, $correo){
        $usuario = $this->escapar($usuario);
        $correo = $this->escapar($correo);

        $sql = "SELECT id_usuario
                FROM usuarios
                WHERE usuario = '$usuario'
                   OR correo = '$correo'
                LIMIT 1";

        $resultado = $this->con->consultaRetorno($sql);
        return mysqli_num_rows($resultado) > 0;
    }

    /** Devuelve el último id insertado usando la conexión de esta clase. */
    public function ultimoId(){
        return mysqli_insert_id($this->con->getConexion());
    }

    /** Lista cuentas de prestador que todavía no tienen perfil profesional. */
    public function listarPrestadoresDisponibles(){
        $sql = "SELECT u.id_usuario, u.nombre, u.usuario
                FROM usuarios u
                LEFT JOIN prestadores p
                    ON u.id_usuario = p.id_usuario
                WHERE u.bandera = 2
                  AND u.estado = 'activo'
                  AND p.id_prestador IS NULL
                ORDER BY u.nombre ASC";

        return $this->con->consultaRetorno($sql);
    }

    public function crear(){
        $nombre = $this->escapar($this->nombre);
        $correo = $this->escapar($this->correo);
        $telefono = $this->escapar($this->telefono);
        $usuario = $this->escapar($this->usuario);
        $password = $this->escapar($this->password);
        $bandera = (int)$this->bandera;
        $estado = $this->escapar($this->estado);

        $sql = "INSERT INTO usuarios
                (nombre, correo, telefono, usuario, password, bandera, estado)
                VALUES
                ('$nombre', '$correo', '$telefono', '$usuario', '$password', $bandera, '$estado')";

        return $this->con->consultaSimple($sql);
    }

    public function consultar(){
        $id_usuario = (int)$this->id_usuario;

        $sql = "SELECT * FROM usuarios
                WHERE id_usuario = $id_usuario
                LIMIT 1";

        $resultado = $this->con->consultaRetorno($sql);
        $row = mysqli_fetch_assoc($resultado);

        if (!$row) {
            return false;
        }

        foreach ($row as $atributo => $contenido) {
            if (property_exists($this, $atributo)) {
                $this->$atributo = $contenido;
            }
        }

        return $row;
    }

    public function editar(){
        $id_usuario = (int)$this->id_usuario;
        $nombre = $this->escapar($this->nombre);
        $correo = $this->escapar($this->correo);
        $telefono = $this->escapar($this->telefono);
        $usuario = $this->escapar($this->usuario);
        $password = $this->escapar($this->password);
        $bandera = (int)$this->bandera;
        $estado = $this->escapar($this->estado);

        $sql = "UPDATE usuarios SET
                    nombre = '$nombre',
                    correo = '$correo',
                    telefono = '$telefono',
                    usuario = '$usuario',
                    password = '$password',
                    bandera = $bandera,
                    estado = '$estado'
                WHERE id_usuario = $id_usuario";

        return $this->con->consultaSimple($sql);
    }

    public function eliminar(){
        $id_usuario = (int)$this->id_usuario;

        return $this->con->consultaSimple(
            "DELETE FROM usuarios WHERE id_usuario = $id_usuario"
        );
    }
}
?>
