<?php
/**
 * Enrutador del sistema: decide qué vista cargar según el parámetro recibido.
 */

/*
 * SECCIONES DEL ARCHIVO
 * - Propósito: Enrutador de los paneles de Kindo.
 * - Entrada de datos: parámetro GET cargar.
 * - Proceso: valida sesión, valida rol y carga la vista solicitada.
 * - Salida: vista PHP correspondiente o redirección al inicio.
 */
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

class enrutador
{
    public $con;

    /** Constructor: inicializa la conexión para mantener la estructura de Rutea. */
    public function __construct()
    {
        $this->con = new conexion();
    }

    /** Revisa si la sesión está activa. */
    private function sesionActiva()
    {
        return (isset($_SESSION['validada']) && $_SESSION['validada'] == 1);
    }

    /** Revisa si el usuario conectado es administrador. */
    private function esAdministrador()
    {
        return (
            $this->sesionActiva()
            && isset($_SESSION['bandera'])
            && $_SESSION['bandera'] == 1
        );
    }

    /** Revisa si el usuario conectado es prestador. */
    private function esPrestador()
    {
        return (
            $this->sesionActiva()
            && isset($_SESSION['bandera'])
            && $_SESSION['bandera'] == 2
        );
    }

    /** Revisa si el usuario conectado es cliente. */
    private function esCliente()
    {
        return (
            $this->sesionActiva()
            && isset($_SESSION['bandera'])
            && $_SESSION['bandera'] == 3
        );
    }

    /** Carga una vista solo si el usuario tiene permiso. */
    public function cargarVista($vista)
    {
        if (!$this->sesionActiva()) {
            echo " <script language='JavaScript'> window.location.href='login.php'; </script>";
            return;
        }

        switch ($vista) {
            case "inicioprestador":
            case "crearprestador":
            case "editarprestador":
            case "eliminarprestador":
                if ($this->esAdministrador()) {
                    include_once('vistas/prestadores/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "inicioservicio":
            case "crearservicio":
            case "editarservicio":
            case "eliminarservicio":
                if ($this->esAdministrador()) {
                    include_once('vistas/servicios/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "iniciocategoria":
            case "crearcategoria":
            case "editarcategoria":
            case "eliminarcategoria":
                if ($this->esAdministrador()) {
                    include_once('vistas/categorias/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "iniciousuario":
            case "crearusuario":
            case "editarusuario":
            case "eliminarusuario":
                if ($this->esAdministrador()) {
                    include_once('vistas/usuarios/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "iniciosolicitud":
                if ($this->esAdministrador()) {
                    include_once('vistas/solicitudes/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "iniciocotizacion":
                if ($this->esAdministrador()) {
                    include_once('vistas/cotizaciones/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "inicioorden":
                if ($this->esAdministrador()) {
                    include_once('vistas/ordenes/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "inicioresena":
                if ($this->esAdministrador()) {
                    include_once('vistas/resenas/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "iniciocomentario":
            case "eliminarcomentario":
                if ($this->esAdministrador()) {
                    include_once('vistas/comentarios/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "inicioreportes":
                if ($this->esAdministrador()) {
                    include_once('reportes/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "perfilprestador":
                if ($this->esPrestador()) {
                    include_once('vistas/perfiles/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "misservicios":
                if ($this->esPrestador()) {
                    include_once('vistas/servicios/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "solicitudesprestador":
                if ($this->esPrestador()) {
                    include_once('vistas/solicitudes/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "cotizacionesprestador":
                if ($this->esPrestador()) {
                    include_once('vistas/cotizaciones/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "ordenesprestador":
                if ($this->esPrestador()) {
                    include_once('vistas/ordenes/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "resenasprestador":
                if ($this->esPrestador()) {
                    $_GET['tab'] = 'reputacion';
                    include_once('vistas/perfiles/perfilprestador.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "perfilcliente":
            case "iniciocliente":
                if ($this->esCliente()) {
                    $carpeta = $vista === 'iniciocliente' ? 'clientes' : 'perfiles';
                    include_once('vistas/' . $carpeta . '/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "buscarservicios":
                if ($this->esCliente()) {
                    include_once('vistas/servicios/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "missolicitudes":
                if ($this->esCliente()) {
                    include_once('vistas/solicitudes/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "miscotizaciones":
                if ($this->esCliente()) {
                    $_GET['tab'] = 'cotizaciones';
                    include_once('vistas/solicitudes/missolicitudes.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "misordenes":
                if ($this->esCliente()) {
                    $_GET['tab'] = 'ordenes';
                    include_once('vistas/solicitudes/missolicitudes.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "favoritoscliente":
                if ($this->esCliente()) {
                    include_once('vistas/favoritos/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "misresenas":
                if ($this->esCliente()) {
                    include_once('vistas/resenas/' . $vista . '.php');
                } else {
                    echo '<div class="alert alert-danger">No tienes permiso para esta vista.</div>';
                }
                break;

            case "cerrar":
                session_destroy();
                echo " <script language='JavaScript'> window.location.href='index.php'; </script>";
                break;

            default:
                echo '<div class="alert alert-danger">Vista no encontrada.</div>';
        }
    }

    /** Valida si se recibió una vista; si no, carga la vista inicial según el rol. */
    public function validarGet($variable)
    {
        if (isset($variable)) {
            return true;
        }

        if ($this->esAdministrador()) {
            include_once __DIR__ . '/../vistas/prestadores/inicioprestador.php';
        } else if ($this->esPrestador()) {
            include_once __DIR__ . '/../vistas/servicios/misservicios.php';
        } else if ($this->esCliente()) {
            include_once __DIR__ . '/../vistas/clientes/iniciocliente.php';
        } else {
            echo " <script language='JavaScript'> window.location.href='login.php'; </script>";
        }

        return false;
    }
}
?>
