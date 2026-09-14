<?php
/** Clase reseñas y calificaciones. */
require_once __DIR__ . '/conexion.php';

class resenas{
    private $id_resena;
    private $id_cliente;
    private $id_servicio;
    private $calificacion;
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
        return "SELECT r.*,
                       u.nombre AS cliente,
                       s.nombre_servicio,
                       p.id_prestador,
                       p.nombre_comercial
                FROM resenas r
                INNER JOIN usuarios u
                    ON r.id_cliente = u.id_usuario
                INNER JOIN servicios s
                    ON r.id_servicio = s.id_servicio
                INNER JOIN prestadores p
                    ON s.id_prestador = p.id_prestador";
    }

    public function listar(){
        return $this->con->consultaRetorno(
            $this->selectBase() . " ORDER BY r.id_resena DESC"
        );
    }

    public function listarPorCliente($id_cliente){
        $id_cliente = (int)$id_cliente;

        $sql = $this->selectBase() . "
                WHERE r.id_cliente = $id_cliente
                ORDER BY r.id_resena DESC";

        return $this->con->consultaRetorno($sql);
    }

    public function listarPorPrestador($id_prestador){
        $id_prestador = (int)$id_prestador;

        $sql = $this->selectBase() . "
                WHERE p.id_prestador = $id_prestador
                ORDER BY r.id_resena DESC";

        return $this->con->consultaRetorno($sql);
    }

    public function promedioServicio($id_servicio){
        $id_servicio = (int)$id_servicio;

        $sql = "SELECT AVG(calificacion) AS promedio,
                       COUNT(*) AS total
                FROM resenas
                WHERE id_servicio = $id_servicio
                  AND estado = 'visible'";

        $resultado = $this->con->consultaRetorno($sql);
        return mysqli_fetch_assoc($resultado);
    }

    public function crear(){
        $id_cliente = (int)$this->id_cliente;
        $id_servicio = (int)$this->id_servicio;
        $calificacion = max(1, min(5, (int)$this->calificacion));
        $comentario = $this->escapar($this->comentario);
        $estado = $this->escapar($this->estado ?: 'visible');

        $sql = "INSERT INTO resenas
                (id_cliente, id_servicio, calificacion, comentario, estado)
                VALUES
                ($id_cliente, $id_servicio, $calificacion, '$comentario', '$estado')";

        return $this->con->consultaSimple($sql);
    }

    public function editarEstado(){
        $id_resena = (int)$this->id_resena;
        $estado = $this->escapar($this->estado);

        $sql = "UPDATE resenas
                SET estado = '$estado'
                WHERE id_resena = $id_resena";

        return $this->con->consultaSimple($sql);
    }

    public function eliminar(){
        $id_resena = (int)$this->id_resena;

        return $this->con->consultaSimple(
            "DELETE FROM resenas WHERE id_resena = $id_resena"
        );
    }
}
?>
