<?php
/** Clase favoritos del cliente. */
require_once __DIR__ . '/conexion.php';

class favoritos{
    private $id_favorito;
    private $id_cliente;
    private $id_servicio;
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

    public function listarPorCliente($id_cliente){
        $id_cliente = (int)$id_cliente;

        $sql = "SELECT f.*,
                       s.nombre_servicio,
                       s.precio_base,
                       p.nombre_comercial,
                       c.nombre_categoria
                FROM favoritos f
                INNER JOIN servicios s
                    ON f.id_servicio = s.id_servicio
                INNER JOIN prestadores p
                    ON s.id_prestador = p.id_prestador
                INNER JOIN categorias c
                    ON s.id_categoria = c.id_categoria
                WHERE f.id_cliente = $id_cliente
                ORDER BY f.id_favorito DESC";

        return $this->con->consultaRetorno($sql);
    }

    public function crear(){
        $id_cliente = (int)$this->id_cliente;
        $id_servicio = (int)$this->id_servicio;

        $sql = "INSERT IGNORE INTO favoritos
                (id_cliente, id_servicio)
                VALUES
                ($id_cliente, $id_servicio)";

        return $this->con->consultaSimple($sql);
    }

    public function eliminar(){
        $id_cliente = (int)$this->id_cliente;
        $id_servicio = (int)$this->id_servicio;

        $sql = "DELETE FROM favoritos
                WHERE id_cliente = $id_cliente
                  AND id_servicio = $id_servicio";

        return $this->con->consultaSimple($sql);
    }
}
?>
