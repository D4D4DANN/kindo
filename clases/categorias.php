<?php
/** Clase categorías de servicio. */
require_once __DIR__ . '/conexion.php';

class categorias{
    private $id_categoria;
    private $nombre_categoria;
    private $descripcion;
    private $icono;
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
        $sql = "SELECT * FROM categorias
                ORDER BY id_categoria ASC";

        return $this->con->consultaRetorno($sql);
    }

    public function listarActivas(){
        $sql = "SELECT * FROM categorias
                WHERE estado = 'activo'
                ORDER BY nombre_categoria ASC";

        return $this->con->consultaRetorno($sql);
    }

    public function crear(){
        $nombre_categoria = $this->escapar($this->nombre_categoria);
        $descripcion = $this->escapar($this->descripcion);
        $icono = $this->escapar($this->icono);
        $estado = $this->escapar($this->estado);

        $sql = "INSERT INTO categorias
                (nombre_categoria, descripcion, icono, estado)
                VALUES
                ('$nombre_categoria', '$descripcion', '$icono', '$estado')";

        return $this->con->consultaSimple($sql);
    }

    public function consultar(){
        $id_categoria = (int)$this->id_categoria;

        $sql = "SELECT * FROM categorias
                WHERE id_categoria = $id_categoria
                LIMIT 1";

        $resultado = $this->con->consultaRetorno($sql);
        return mysqli_fetch_assoc($resultado) ?: false;
    }

    public function editar(){
        $id_categoria = (int)$this->id_categoria;
        $nombre_categoria = $this->escapar($this->nombre_categoria);
        $descripcion = $this->escapar($this->descripcion);
        $icono = $this->escapar($this->icono);
        $estado = $this->escapar($this->estado);

        $sql = "UPDATE categorias SET
                    nombre_categoria = '$nombre_categoria',
                    descripcion = '$descripcion',
                    icono = '$icono',
                    estado = '$estado'
                WHERE id_categoria = $id_categoria";

        return $this->con->consultaSimple($sql);
    }

    public function eliminar(){
        $id_categoria = (int)$this->id_categoria;

        $sql = "DELETE FROM categorias
                WHERE id_categoria = $id_categoria";

        return $this->con->consultaSimple($sql);
    }
}
?>
