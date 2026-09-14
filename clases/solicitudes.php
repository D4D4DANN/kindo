<?php
/** Clase solicitudes de servicio. */
require_once __DIR__ . '/conexion.php';

class solicitudes{
    private $id_solicitud;
    private $id_cliente;
    private $id_servicio;
    private $descripcion;
    private $direccion;
    private $fecha_preferida;
    private $presupuesto;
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
        return "SELECT so.*,
                       u.nombre AS cliente,
                       u.telefono AS telefono_cliente,
                       s.nombre_servicio,
                       p.id_prestador,
                       p.nombre_comercial
                FROM solicitudes so
                INNER JOIN usuarios u
                    ON so.id_cliente = u.id_usuario
                INNER JOIN servicios s
                    ON so.id_servicio = s.id_servicio
                INNER JOIN prestadores p
                    ON s.id_prestador = p.id_prestador";
    }

    public function listar(){
        $sql = $this->selectBase() . "
                ORDER BY so.id_solicitud DESC";

        return $this->con->consultaRetorno($sql);
    }

    public function listarPorCliente($id_cliente){
        $id_cliente = (int)$id_cliente;

        $sql = $this->selectBase() . "
                WHERE so.id_cliente = $id_cliente
                ORDER BY so.id_solicitud DESC";

        return $this->con->consultaRetorno($sql);
    }

    public function listarPorPrestador($id_prestador){
        $id_prestador = (int)$id_prestador;

        $sql = $this->selectBase() . "
                WHERE p.id_prestador = $id_prestador
                ORDER BY so.id_solicitud DESC";

        return $this->con->consultaRetorno($sql);
    }

    public function crear(){
        $id_cliente = (int)$this->id_cliente;
        $id_servicio = (int)$this->id_servicio;
        $descripcion = $this->escapar($this->descripcion);
        $direccion = $this->escapar($this->direccion);
        $fecha_preferida = $this->escapar($this->fecha_preferida);
        $estado = $this->escapar($this->estado ?: 'pendiente');

        $presupuesto = ($this->presupuesto === '' || $this->presupuesto === null)
            ? 'NULL'
            : (float)$this->presupuesto;

        $fecha = $fecha_preferida !== ''
            ? "'$fecha_preferida'"
            : 'NULL';

        $sql = "INSERT INTO solicitudes
                (id_cliente, id_servicio, descripcion, direccion,
                 fecha_preferida, presupuesto, estado)
                VALUES
                ($id_cliente, $id_servicio, '$descripcion', '$direccion',
                 $fecha, $presupuesto, '$estado')";

        return $this->con->consultaSimple($sql);
    }

    public function consultar(){
        $id_solicitud = (int)$this->id_solicitud;

        $sql = $this->selectBase() . "
                WHERE so.id_solicitud = $id_solicitud
                LIMIT 1";

        $resultado = $this->con->consultaRetorno($sql);
        return mysqli_fetch_assoc($resultado) ?: false;
    }

    public function editarEstado(){
        $id_solicitud = (int)$this->id_solicitud;
        $estado = $this->escapar($this->estado);

        $sql = "UPDATE solicitudes
                SET estado = '$estado'
                WHERE id_solicitud = $id_solicitud";

        return $this->con->consultaSimple($sql);
    }

    public function eliminar(){
        $id_solicitud = (int)$this->id_solicitud;

        $sql = "DELETE FROM solicitudes
                WHERE id_solicitud = $id_solicitud";

        return $this->con->consultaSimple($sql);
    }
}
?>
