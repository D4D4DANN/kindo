<?php
/**
 * Clase servicios.
 * Administra el CRUD y las consultas públicas de los servicios.
 */
require_once __DIR__ . '/conexion.php';

class servicios{
    private $id_servicio;
    private $id_prestador;
    private $id_categoria;
    private $nombre_servicio;
    private $descripcion;
    private $precio_base;
    private $modalidad;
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
        return "SELECT s.*,
                       c.nombre_categoria,
                       p.nombre_comercial,
                       p.especialidad,
                       u.nombre AS prestador_nombre,
                       u.telefono
                FROM servicios s
                INNER JOIN categorias c
                    ON s.id_categoria = c.id_categoria
                INNER JOIN prestadores p
                    ON s.id_prestador = p.id_prestador
                INNER JOIN usuarios u
                    ON p.id_usuario = u.id_usuario";
    }

    public function listar(){
        $sql = $this->selectBase() . "
                ORDER BY s.id_servicio ASC";

        return $this->con->consultaRetorno($sql);
    }

    public function listarActivos(){
        $sql = $this->selectBase() . "
                WHERE s.estado = 'activo'
                  AND c.estado = 'activo'
                  AND p.estado = 'activo'
                  AND p.estado_verificacion = 'verificado'
                ORDER BY s.id_servicio DESC";

        return $this->con->consultaRetorno($sql);
    }

    public function listarPorPrestador($id_prestador){
        $id_prestador = (int)$id_prestador;

        $sql = $this->selectBase() . "
                WHERE s.id_prestador = $id_prestador
                ORDER BY s.id_servicio DESC";

        return $this->con->consultaRetorno($sql);
    }


    /** Lista los servicios que un cliente ha solicitado, para usarlos en reseñas. */
    public function listarPorCliente($id_cliente){
        $id_cliente = (int)$id_cliente;

        $sql = "SELECT DISTINCT s.id_servicio,
                               s.nombre_servicio,
                               p.nombre_comercial
                FROM solicitudes so
                INNER JOIN servicios s
                    ON so.id_servicio = s.id_servicio
                INNER JOIN prestadores p
                    ON s.id_prestador = p.id_prestador
                WHERE so.id_cliente = $id_cliente
                ORDER BY s.nombre_servicio ASC";

        return $this->con->consultaRetorno($sql);
    }

    public function buscarPublico($valor){
        $valor = $this->escapar($valor);

        $sql = $this->selectBase() . "
                WHERE s.estado = 'activo'
                  AND p.estado = 'activo'
                  AND p.estado_verificacion = 'verificado'
                  AND (
                        s.nombre_servicio LIKE '%$valor%'
                        OR c.nombre_categoria LIKE '%$valor%'
                        OR p.nombre_comercial LIKE '%$valor%'
                        OR s.descripcion LIKE '%$valor%'
                  )
                ORDER BY s.id_servicio DESC";

        return $this->con->consultaRetorno($sql);
    }

    public function crear(){
        $id_prestador = (int)$this->id_prestador;
        $id_categoria = (int)$this->id_categoria;
        $nombre_servicio = $this->escapar($this->nombre_servicio);
        $descripcion = $this->escapar($this->descripcion);
        $precio_base = (float)$this->precio_base;
        $modalidad = $this->escapar($this->modalidad);
        $tiempo_estimado = $this->escapar($this->tiempo_estimado);
        $estado = $this->escapar($this->estado);

        $sql = "INSERT INTO servicios
                (id_prestador, id_categoria, nombre_servicio, descripcion,
                 precio_base, modalidad, tiempo_estimado, estado)
                VALUES
                ($id_prestador, $id_categoria, '$nombre_servicio', '$descripcion',
                 $precio_base, '$modalidad', '$tiempo_estimado', '$estado')";

        return $this->con->consultaSimple($sql);
    }

    public function consultar(){
        $id_servicio = (int)$this->id_servicio;

        $sql = $this->selectBase() . "
                WHERE s.id_servicio = $id_servicio
                LIMIT 1";

        $resultado = $this->con->consultaRetorno($sql);
        return mysqli_fetch_assoc($resultado) ?: false;
    }

    public function editar(){
        $id_servicio = (int)$this->id_servicio;
        $id_prestador = (int)$this->id_prestador;
        $id_categoria = (int)$this->id_categoria;
        $nombre_servicio = $this->escapar($this->nombre_servicio);
        $descripcion = $this->escapar($this->descripcion);
        $precio_base = (float)$this->precio_base;
        $modalidad = $this->escapar($this->modalidad);
        $tiempo_estimado = $this->escapar($this->tiempo_estimado);
        $estado = $this->escapar($this->estado);

        $sql = "UPDATE servicios SET
                    id_prestador = $id_prestador,
                    id_categoria = $id_categoria,
                    nombre_servicio = '$nombre_servicio',
                    descripcion = '$descripcion',
                    precio_base = $precio_base,
                    modalidad = '$modalidad',
                    tiempo_estimado = '$tiempo_estimado',
                    estado = '$estado'
                WHERE id_servicio = $id_servicio";

        return $this->con->consultaSimple($sql);
    }

    public function eliminar(){
        $id_servicio = (int)$this->id_servicio;

        $sql = "DELETE FROM servicios
                WHERE id_servicio = $id_servicio";

        return $this->con->consultaSimple($sql);
    }

    public function editarEstado(){
        $id_servicio = (int)$this->id_servicio;
        $estado = $this->escapar($this->estado);

        return $this->con->consultaSimple(
            "UPDATE servicios SET estado = '$estado' WHERE id_servicio = $id_servicio"
        );
    }
}
?>
