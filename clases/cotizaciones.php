<?php
/** Clase cotizaciones. */
require_once __DIR__ . '/conexion.php';

class cotizaciones{
    private $id_cotizacion;
    private $id_solicitud;
    private $id_prestador;
    private $monto;
    private $descripcion;
    private $tiempo_estimado;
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
                       so.id_cliente,
                       s.nombre_servicio,
                       u.nombre AS cliente,
                       p.nombre_comercial
                FROM cotizaciones c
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
            $this->selectBase() . " ORDER BY c.id_cotizacion DESC"
        );
    }

    public function listarPorPrestador($id_prestador){
        $id_prestador = (int)$id_prestador;

        $sql = $this->selectBase() . "
                WHERE c.id_prestador = $id_prestador
                ORDER BY c.id_cotizacion DESC";

        return $this->con->consultaRetorno($sql);
    }

    public function listarPorCliente($id_cliente){
        $id_cliente = (int)$id_cliente;

        $sql = $this->selectBase() . "
                WHERE so.id_cliente = $id_cliente
                ORDER BY c.id_cotizacion DESC";

        return $this->con->consultaRetorno($sql);
    }

    public function crear(){
        $id_solicitud = (int)$this->id_solicitud;
        $id_prestador = (int)$this->id_prestador;
        $monto = (float)$this->monto;
        $descripcion = $this->escapar($this->descripcion);
        $tiempo_estimado = $this->escapar($this->tiempo_estimado);
        $estado = $this->escapar($this->estado ?: 'enviada');

        $sql = "INSERT INTO cotizaciones
                (id_solicitud, id_prestador, monto, descripcion,
                 tiempo_estimado, estado)
                VALUES
                ($id_solicitud, $id_prestador, $monto, '$descripcion',
                 '$tiempo_estimado', '$estado')";

        return $this->con->consultaSimple($sql);
    }

    public function consultar(){
        $id_cotizacion = (int)$this->id_cotizacion;

        $sql = $this->selectBase() . "
                WHERE c.id_cotizacion = $id_cotizacion
                LIMIT 1";

        $resultado = $this->con->consultaRetorno($sql);
        return mysqli_fetch_assoc($resultado) ?: false;
    }

    public function editarEstado(){
        $id_cotizacion = (int)$this->id_cotizacion;
        $estado = $this->escapar($this->estado);

        $sql = "UPDATE cotizaciones
                SET estado = '$estado'
                WHERE id_cotizacion = $id_cotizacion";

        return $this->con->consultaSimple($sql);
    }

    public function eliminar(){
        $id_cotizacion = (int)$this->id_cotizacion;

        return $this->con->consultaSimple(
            "DELETE FROM cotizaciones WHERE id_cotizacion = $id_cotizacion"
        );
    }
}
?>
