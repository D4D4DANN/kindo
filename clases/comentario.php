<?php
/**
 * Clase comentarios.
 * Los comentarios se relacionan con un cliente y un servicio.
 */
require_once __DIR__ . '/conexion.php';

class comentarios{
    private $id_comentario;
    private $id_cliente;
    private $id_servicio;
    private $comentario;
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
        return "SELECT c.*,
                       u.nombre AS cliente,
                       u.correo,
                       s.nombre_servicio,
                       p.nombre_comercial
                FROM comentarios c
                INNER JOIN usuarios u
                    ON c.id_cliente = u.id_usuario
                INNER JOIN servicios s
                    ON c.id_servicio = s.id_servicio
                INNER JOIN prestadores p
                    ON s.id_prestador = p.id_prestador";
    }

    public function listar(){
        return $this->con->consultaRetorno(
            $this->selectBase() . " ORDER BY c.id_comentario DESC"
        );
    }

    public function listarPorServicio($id_servicio){
        $id_servicio = (int)$id_servicio;

        $sql = $this->selectBase() . "
                WHERE c.id_servicio = $id_servicio
                  AND c.estado = 'visible'
                ORDER BY c.fecha_registro DESC";

        return $this->con->consultaRetorno($sql);
    }

    public function crear(){
        $id_cliente = (int)$this->id_cliente;
        $id_servicio = (int)$this->id_servicio;
        $comentario = $this->escapar($this->comentario);
        $estado = $this->escapar($this->estado ?: 'visible');

        $sql = "INSERT INTO comentarios
                (id_cliente, id_servicio, comentario, estado)
                VALUES
                ($id_cliente, $id_servicio, '$comentario', '$estado')";

        return $this->con->consultaSimple($sql);
    }

    public function consultar(){
        $id_comentario = (int)$this->id_comentario;

        $sql = $this->selectBase() . "
                WHERE c.id_comentario = $id_comentario
                LIMIT 1";

        $resultado = $this->con->consultaRetorno($sql);
        return mysqli_fetch_assoc($resultado) ?: false;
    }

    public function editarEstado(){
        $id_comentario = (int)$this->id_comentario;
        $estado = $this->escapar($this->estado);

        $sql = "UPDATE comentarios
                SET estado = '$estado'
                WHERE id_comentario = $id_comentario";

        return $this->con->consultaSimple($sql);
    }

    public function eliminar(){
        $id_comentario = (int)$this->id_comentario;

        return $this->con->consultaSimple(
            "DELETE FROM comentarios WHERE id_comentario = $id_comentario"
        );
    }
}
?>
