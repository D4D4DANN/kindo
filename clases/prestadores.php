<?php
/**
 * Clase prestadores.
 * Administra los perfiles profesionales vinculados a usuarios prestadores.
 */
require_once __DIR__ . '/conexion.php';

class prestadores{
    private $id_prestador;
    private $id_usuario;
    private $nombre_comercial;
    private $especialidad;
    private $descripcion;
    private $direccion;
    private $disponibilidad;
    private $radio_cobertura;
    private $foto;
    private $estado_verificacion;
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

    private function selectBase(){
        return "SELECT p.*,
                       u.nombre,
                       u.correo,
                       u.telefono,
                       u.usuario
                FROM prestadores p
                INNER JOIN usuarios u
                    ON p.id_usuario = u.id_usuario";
    }

    public function listar(){
        $sql = $this->selectBase() . "
                ORDER BY p.id_prestador ASC";

        return $this->con->consultaRetorno($sql);
    }

    public function listarVerificados(){
        $sql = $this->selectBase() . "
                WHERE p.estado = 'activo'
                  AND p.estado_verificacion = 'verificado'
                  AND u.estado = 'activo'
                ORDER BY p.nombre_comercial ASC";

        return $this->con->consultaRetorno($sql);
    }

    public function crear(){
        $id_usuario = (int)$this->id_usuario;
        $nombre_comercial = $this->escapar($this->nombre_comercial);
        $especialidad = $this->escapar($this->especialidad);
        $descripcion = $this->escapar($this->descripcion);
        $direccion = $this->escapar($this->direccion);
        $disponibilidad = $this->escapar($this->disponibilidad);
        $radio_cobertura = (int)$this->radio_cobertura;
        $foto = $this->escapar($this->foto);
        $estado_verificacion = $this->escapar($this->estado_verificacion);
        $estado = $this->escapar($this->estado);

        $sql = "INSERT INTO prestadores
                (id_usuario, nombre_comercial, especialidad, descripcion, direccion,
                 disponibilidad, radio_cobertura, foto, estado_verificacion, estado)
                VALUES
                ($id_usuario, '$nombre_comercial', '$especialidad', '$descripcion', '$direccion',
                 '$disponibilidad', $radio_cobertura, '$foto', '$estado_verificacion', '$estado')";

        return $this->con->consultaSimple($sql);
    }

    public function consultar(){
        $id_prestador = (int)$this->id_prestador;

        $sql = $this->selectBase() . "
                WHERE p.id_prestador = $id_prestador
                LIMIT 1";

        $resultado = $this->con->consultaRetorno($sql);
        return mysqli_fetch_assoc($resultado) ?: false;
    }

    public function consultarPorUsuario($id_usuario){
        $id_usuario = (int)$id_usuario;

        $sql = $this->selectBase() . "
                WHERE p.id_usuario = $id_usuario
                LIMIT 1";

        $resultado = $this->con->consultaRetorno($sql);
        return mysqli_fetch_assoc($resultado) ?: false;
    }

    public function editar(){
        $id_prestador = (int)$this->id_prestador;
        $nombre_comercial = $this->escapar($this->nombre_comercial);
        $especialidad = $this->escapar($this->especialidad);
        $descripcion = $this->escapar($this->descripcion);
        $direccion = $this->escapar($this->direccion);
        $disponibilidad = $this->escapar($this->disponibilidad);
        $radio_cobertura = (int)$this->radio_cobertura;
        $estado_verificacion = $this->escapar($this->estado_verificacion);
        $estado = $this->escapar($this->estado);

        $sql = "UPDATE prestadores SET
                    nombre_comercial = '$nombre_comercial',
                    especialidad = '$especialidad',
                    descripcion = '$descripcion',
                    direccion = '$direccion',
                    disponibilidad = '$disponibilidad',
                    radio_cobertura = $radio_cobertura,
                    estado_verificacion = '$estado_verificacion',
                    estado = '$estado'
                WHERE id_prestador = $id_prestador";

        return $this->con->consultaSimple($sql);
    }

    public function eliminar(){
        $id_prestador = (int)$this->id_prestador;

        $sql = "DELETE FROM prestadores
                WHERE id_prestador = $id_prestador";

        return $this->con->consultaSimple($sql);
    }
}
?>
