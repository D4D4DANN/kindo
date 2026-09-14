<?php
/** Clase órdenes de servicio. */
require_once __DIR__ . '/conexion.php';

class ordenes{
    private $id_orden;
    private $id_cotizacion;
    private $total;
    private $estado;
    private $fecha_inicio;
    private $fecha_finalizacion;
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
        return "SELECT o.*,
                       c.id_solicitud,
                       s.nombre_servicio,
                       u.nombre AS cliente,
                       p.nombre_comercial,
                       so.id_cliente,
                       c.id_prestador
                FROM ordenes o
                INNER JOIN cotizaciones c
                    ON o.id_cotizacion = c.id_cotizacion
                INNER JOIN solicitudes so
                    ON c.id_solicitud = so.id_solicitud
                INNER JOIN servicios s
                    ON so.id_servicio = s.id_servicio
                INNER JOIN usuarios u
                    ON so.id_cliente = u.id_usuario
                INNER JOIN prestadores p
                    ON c.id_prestador = p.id_prestador";
    }

    public function listar(){
        return $this->con->consultaRetorno(
            $this->selectBase() . " ORDER BY o.id_orden DESC"
        );
    }

    public function listarPorCliente($id_cliente){
        $id_cliente = (int)$id_cliente;

        $sql = $this->selectBase() . "
                WHERE so.id_cliente = $id_cliente
                ORDER BY o.id_orden DESC";

        return $this->con->consultaRetorno($sql);
    }

    public function listarPorPrestador($id_prestador){
        $id_prestador = (int)$id_prestador;

        $sql = $this->selectBase() . "
                WHERE c.id_prestador = $id_prestador
                ORDER BY o.id_orden DESC";

        return $this->con->consultaRetorno($sql);
    }

    public function crear(){
        $id_cotizacion = (int)$this->id_cotizacion;
        $total = (float)$this->total;
        $estado = $this->escapar($this->estado ?: 'pendiente');

        $sql = "INSERT INTO ordenes
                (id_cotizacion, total, estado)
                VALUES
                ($id_cotizacion, $total, '$estado')";

        return $this->con->consultaSimple($sql);
    }

    public function consultar(){
        $id_orden = (int)$this->id_orden;

        $sql = $this->selectBase() . "
                WHERE o.id_orden = $id_orden
                LIMIT 1";

        $resultado = $this->con->consultaRetorno($sql);
        return mysqli_fetch_assoc($resultado) ?: false;
    }

    public function editarEstado(){
        $id_orden = (int)$this->id_orden;
        $estado = $this->escapar($this->estado);

        $sql = "UPDATE ordenes
                SET estado = '$estado'
                WHERE id_orden = $id_orden";

        return $this->con->consultaSimple($sql);
    }

    public function eliminar(){
        $id_orden = (int)$this->id_orden;

        return $this->con->consultaSimple(
            "DELETE FROM ordenes WHERE id_orden = $id_orden"
        );
    }
}
?>
