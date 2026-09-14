<?php
/**
 * Controladores principales de Kindo.
 *
 * Conservan el patrón utilizado en Rutea:
 * vista -> controlador -> clase del modelo.
 */
require_once __DIR__ . '/../clases/usuarios.php';
require_once __DIR__ . '/../clases/prestadores.php';
require_once __DIR__ . '/../clases/categorias.php';
require_once __DIR__ . '/../clases/servicios.php';
require_once __DIR__ . '/../clases/solicitudes.php';
require_once __DIR__ . '/../clases/cotizaciones.php';
require_once __DIR__ . '/../clases/ordenes.php';
require_once __DIR__ . '/../clases/resenas.php';
require_once __DIR__ . '/../clases/favoritos.php';
require_once __DIR__ . '/../clases/comentario.php';


/** Controlador de usuarios. */
class controladorusuario{
    private $usuario;

    public function __construct(){
        $this->usuario = new usuarios();
    }

    public function index(){
        return $this->usuario->listar();
    }

    /** Revisa si el usuario o correo ya están registrados. */
    public function existe($usuario, $correo){
        return $this->usuario->existe($usuario, $correo);
    }

    /** Devuelve el id generado por el último registro de usuario. */
    public function ultimoId(){
        return $this->usuario->ultimoId();
    }

    /** Lista cuentas tipo prestador que aún no tienen perfil profesional. */
    public function prestadoresDisponibles(){
        return $this->usuario->listarPrestadoresDisponibles();
    }

    public function crear($nombre, $correo, $telefono, $usuario, $password, $bandera, $estado){
        $this->usuario->set('nombre', $nombre);
        $this->usuario->set('correo', $correo);
        $this->usuario->set('telefono', $telefono);
        $this->usuario->set('usuario', $usuario);
        $this->usuario->set('password', $password);
        $this->usuario->set('bandera', $bandera);
        $this->usuario->set('estado', $estado);

        return $this->usuario->crear();
    }

    public function consultar($id_usuario){
        $this->usuario->set('id_usuario', $id_usuario);
        return $this->usuario->consultar();
    }

    public function editar($id_usuario, $nombre, $correo, $telefono, $usuario, $password, $bandera, $estado){
        $this->usuario->set('id_usuario', $id_usuario);
        $this->usuario->set('nombre', $nombre);
        $this->usuario->set('correo', $correo);
        $this->usuario->set('telefono', $telefono);
        $this->usuario->set('usuario', $usuario);
        $this->usuario->set('password', $password);
        $this->usuario->set('bandera', $bandera);
        $this->usuario->set('estado', $estado);

        return $this->usuario->editar();
    }

    public function eliminar($id_usuario){
        $this->usuario->set('id_usuario', $id_usuario);
        return $this->usuario->eliminar();
    }
}


/** Controlador de prestadores. */
class controladorprestador{
    private $prestador;

    public function __construct(){
        $this->prestador = new prestadores();
    }

    public function index(){
        return $this->prestador->listar();
    }

    public function verificados(){
        return $this->prestador->listarVerificados();
    }

    public function consultar($id_prestador){
        $this->prestador->set('id_prestador', $id_prestador);
        return $this->prestador->consultar();
    }

    public function consultarPorUsuario($id_usuario){
        return $this->prestador->consultarPorUsuario($id_usuario);
    }

    public function crear(
        $id_usuario,
        $nombre_comercial,
        $especialidad,
        $descripcion,
        $direccion,
        $disponibilidad,
        $radio_cobertura,
        $estado_verificacion,
        $estado
    ){
        $this->prestador->set('id_usuario', $id_usuario);
        $this->prestador->set('nombre_comercial', $nombre_comercial);
        $this->prestador->set('especialidad', $especialidad);
        $this->prestador->set('descripcion', $descripcion);
        $this->prestador->set('direccion', $direccion);
        $this->prestador->set('disponibilidad', $disponibilidad);
        $this->prestador->set('radio_cobertura', $radio_cobertura);
        $this->prestador->set('foto', '');
        $this->prestador->set('estado_verificacion', $estado_verificacion);
        $this->prestador->set('estado', $estado);

        return $this->prestador->crear();
    }

    public function editar(
        $id_prestador,
        $nombre_comercial,
        $especialidad,
        $descripcion,
        $direccion,
        $disponibilidad,
        $radio_cobertura,
        $estado_verificacion,
        $estado
    ){
        $this->prestador->set('id_prestador', $id_prestador);
        $this->prestador->set('nombre_comercial', $nombre_comercial);
        $this->prestador->set('especialidad', $especialidad);
        $this->prestador->set('descripcion', $descripcion);
        $this->prestador->set('direccion', $direccion);
        $this->prestador->set('disponibilidad', $disponibilidad);
        $this->prestador->set('radio_cobertura', $radio_cobertura);
        $this->prestador->set('estado_verificacion', $estado_verificacion);
        $this->prestador->set('estado', $estado);

        return $this->prestador->editar();
    }

    public function eliminar($id_prestador){
        $this->prestador->set('id_prestador', $id_prestador);
        return $this->prestador->eliminar();
    }
}


/** Controlador de categorías. */
class controladorcategoria{
    private $categoria;

    public function __construct(){
        $this->categoria = new categorias();
    }

    public function index(){
        return $this->categoria->listar();
    }

    public function activas(){
        return $this->categoria->listarActivas();
    }

    public function crear($nombre_categoria, $descripcion, $icono, $estado){
        $this->categoria->set('nombre_categoria', $nombre_categoria);
        $this->categoria->set('descripcion', $descripcion);
        $this->categoria->set('icono', $icono);
        $this->categoria->set('estado', $estado);

        return $this->categoria->crear();
    }

    public function consultar($id_categoria){
        $this->categoria->set('id_categoria', $id_categoria);
        return $this->categoria->consultar();
    }

    public function editar($id_categoria, $nombre_categoria, $descripcion, $icono, $estado){
        $this->categoria->set('id_categoria', $id_categoria);
        $this->categoria->set('nombre_categoria', $nombre_categoria);
        $this->categoria->set('descripcion', $descripcion);
        $this->categoria->set('icono', $icono);
        $this->categoria->set('estado', $estado);

        return $this->categoria->editar();
    }

    public function eliminar($id_categoria){
        $this->categoria->set('id_categoria', $id_categoria);
        return $this->categoria->eliminar();
    }
}


/** Controlador de servicios. */
class controladorservicio{
    private $servicio;

    public function __construct(){
        $this->servicio = new servicios();
    }

    public function index(){
        return $this->servicio->listar();
    }

    public function activos(){
        return $this->servicio->listarActivos();
    }

    public function buscar($valor){
        return $this->servicio->buscarPublico($valor);
    }

    /** Lista servicios relacionados con un cliente. */
    public function porCliente($id_cliente){
        return $this->servicio->listarPorCliente($id_cliente);
    }

    public function porPrestador($id_prestador){
        return $this->servicio->listarPorPrestador($id_prestador);
    }

    public function crear(
        $id_prestador,
        $id_categoria,
        $nombre_servicio,
        $descripcion,
        $precio_base,
        $modalidad,
        $tiempo_estimado,
        $estado
    ){
        $this->servicio->set('id_prestador', $id_prestador);
        $this->servicio->set('id_categoria', $id_categoria);
        $this->servicio->set('nombre_servicio', $nombre_servicio);
        $this->servicio->set('descripcion', $descripcion);
        $this->servicio->set('precio_base', $precio_base);
        $this->servicio->set('modalidad', $modalidad);
        $this->servicio->set('tiempo_estimado', $tiempo_estimado);
        $this->servicio->set('estado', $estado);

        return $this->servicio->crear();
    }

    public function consultar($id_servicio){
        $this->servicio->set('id_servicio', $id_servicio);
        return $this->servicio->consultar();
    }

    public function editar(
        $id_servicio,
        $id_prestador,
        $id_categoria,
        $nombre_servicio,
        $descripcion,
        $precio_base,
        $modalidad,
        $tiempo_estimado,
        $estado
    ){
        $this->servicio->set('id_servicio', $id_servicio);
        $this->servicio->set('id_prestador', $id_prestador);
        $this->servicio->set('id_categoria', $id_categoria);
        $this->servicio->set('nombre_servicio', $nombre_servicio);
        $this->servicio->set('descripcion', $descripcion);
        $this->servicio->set('precio_base', $precio_base);
        $this->servicio->set('modalidad', $modalidad);
        $this->servicio->set('tiempo_estimado', $tiempo_estimado);
        $this->servicio->set('estado', $estado);

        return $this->servicio->editar();
    }

    public function eliminar($id_servicio){
        $this->servicio->set('id_servicio', $id_servicio);
        return $this->servicio->eliminar();
    }

    public function estado($id_servicio, $estado){
        $this->servicio->set('id_servicio', $id_servicio);
        $this->servicio->set('estado', $estado);
        return $this->servicio->editarEstado();
    }
}


/** Controlador de solicitudes. */
class controladorsolicitud{
    private $solicitud;

    public function __construct(){
        $this->solicitud = new solicitudes();
    }

    public function index(){
        return $this->solicitud->listar();
    }

    public function porCliente($id_cliente){
        return $this->solicitud->listarPorCliente($id_cliente);
    }

    public function porPrestador($id_prestador){
        return $this->solicitud->listarPorPrestador($id_prestador);
    }

    public function crear(
        $id_cliente,
        $id_servicio,
        $descripcion,
        $direccion,
        $fecha_preferida,
        $presupuesto,
        $estado = 'pendiente'
    ){
        $this->solicitud->set('id_cliente', $id_cliente);
        $this->solicitud->set('id_servicio', $id_servicio);
        $this->solicitud->set('descripcion', $descripcion);
        $this->solicitud->set('direccion', $direccion);
        $this->solicitud->set('fecha_preferida', $fecha_preferida);
        $this->solicitud->set('presupuesto', $presupuesto);
        $this->solicitud->set('estado', $estado);

        return $this->solicitud->crear();
    }

    public function consultar($id_solicitud){
        $this->solicitud->set('id_solicitud', $id_solicitud);
        return $this->solicitud->consultar();
    }

    public function estado($id_solicitud, $estado){
        $this->solicitud->set('id_solicitud', $id_solicitud);
        $this->solicitud->set('estado', $estado);
        return $this->solicitud->editarEstado();
    }

    public function eliminar($id_solicitud){
        $this->solicitud->set('id_solicitud', $id_solicitud);
        return $this->solicitud->eliminar();
    }
}


/** Controlador de cotizaciones. */
class controladorcotizacion{
    private $cotizacion;

    public function __construct(){
        $this->cotizacion = new cotizaciones();
    }

    public function index(){
        return $this->cotizacion->listar();
    }

    public function porCliente($id_cliente){
        return $this->cotizacion->listarPorCliente($id_cliente);
    }

    public function porPrestador($id_prestador){
        return $this->cotizacion->listarPorPrestador($id_prestador);
    }

    public function crear(
        $id_solicitud,
        $id_prestador,
        $monto,
        $descripcion,
        $tiempo_estimado,
        $estado = 'enviada'
    ){
        $this->cotizacion->set('id_solicitud', $id_solicitud);
        $this->cotizacion->set('id_prestador', $id_prestador);
        $this->cotizacion->set('monto', $monto);
        $this->cotizacion->set('descripcion', $descripcion);
        $this->cotizacion->set('tiempo_estimado', $tiempo_estimado);
        $this->cotizacion->set('estado', $estado);

        return $this->cotizacion->crear();
    }

    public function consultar($id_cotizacion){
        $this->cotizacion->set('id_cotizacion', $id_cotizacion);
        return $this->cotizacion->consultar();
    }

    public function estado($id_cotizacion, $estado){
        $this->cotizacion->set('id_cotizacion', $id_cotizacion);
        $this->cotizacion->set('estado', $estado);
        return $this->cotizacion->editarEstado();
    }

    public function eliminar($id_cotizacion){
        $this->cotizacion->set('id_cotizacion', $id_cotizacion);
        return $this->cotizacion->eliminar();
    }
}


/** Controlador de órdenes. */
class controladororden{
    private $orden;

    public function __construct(){
        $this->orden = new ordenes();
    }

    public function index(){
        return $this->orden->listar();
    }

    public function porCliente($id_cliente){
        return $this->orden->listarPorCliente($id_cliente);
    }

    public function porPrestador($id_prestador){
        return $this->orden->listarPorPrestador($id_prestador);
    }

    public function crear($id_cotizacion, $total, $estado = 'pendiente'){
        $this->orden->set('id_cotizacion', $id_cotizacion);
        $this->orden->set('total', $total);
        $this->orden->set('estado', $estado);

        return $this->orden->crear();
    }

    public function estado($id_orden, $estado){
        $this->orden->set('id_orden', $id_orden);
        $this->orden->set('estado', $estado);
        return $this->orden->editarEstado();
    }
}


/** Controlador de reseñas. */
class controladorresena{
    private $resena;

    public function __construct(){
        $this->resena = new resenas();
    }

    public function index(){
        return $this->resena->listar();
    }

    public function porCliente($id_cliente){
        return $this->resena->listarPorCliente($id_cliente);
    }

    public function porPrestador($id_prestador){
        return $this->resena->listarPorPrestador($id_prestador);
    }

    public function crear($id_cliente, $id_servicio, $calificacion, $comentario, $estado = 'visible'){
        $this->resena->set('id_cliente', $id_cliente);
        $this->resena->set('id_servicio', $id_servicio);
        $this->resena->set('calificacion', $calificacion);
        $this->resena->set('comentario', $comentario);
        $this->resena->set('estado', $estado);

        return $this->resena->crear();
    }

    public function estado($id_resena, $estado){
        $this->resena->set('id_resena', $id_resena);
        $this->resena->set('estado', $estado);
        return $this->resena->editarEstado();
    }

    public function eliminar($id_resena){
        $this->resena->set('id_resena', $id_resena);
        return $this->resena->eliminar();
    }
}


/** Controlador de favoritos. */
class controladorfavorito{
    private $favorito;

    public function __construct(){
        $this->favorito = new favoritos();
    }

    public function porCliente($id_cliente){
        return $this->favorito->listarPorCliente($id_cliente);
    }

    public function crear($id_cliente, $id_servicio){
        $this->favorito->set('id_cliente', $id_cliente);
        $this->favorito->set('id_servicio', $id_servicio);
        return $this->favorito->crear();
    }

    public function eliminar($id_cliente, $id_servicio){
        $this->favorito->set('id_cliente', $id_cliente);
        $this->favorito->set('id_servicio', $id_servicio);
        return $this->favorito->eliminar();
    }
}


/** Controlador de comentarios de servicios. */
class controladorcomentario{
    private $comentario;

    public function __construct(){
        $this->comentario = new comentarios();
    }

    public function index(){
        return $this->comentario->listar();
    }

    public function porServicio($id_servicio){
        return $this->comentario->listarPorServicio($id_servicio);
    }

    public function crear($id_cliente, $id_servicio, $texto, $estado = 'visible'){
        $this->comentario->set('id_cliente', $id_cliente);
        $this->comentario->set('id_servicio', $id_servicio);
        $this->comentario->set('comentario', $texto);
        $this->comentario->set('estado', $estado);

        return $this->comentario->crear();
    }

    public function estado($id_comentario, $estado){
        $this->comentario->set('id_comentario', $id_comentario);
        $this->comentario->set('estado', $estado);
        return $this->comentario->editarEstado();
    }

    public function eliminar($id_comentario){
        $this->comentario->set('id_comentario', $id_comentario);
        return $this->comentario->eliminar();
    }
}
?>
