<?php 
class Controlador {

    private $modelo;

    public function __construct()
    {
        // instanciamos modelo y mandamos a llamar la prueba
        $this->modelo = new Modelo();
    }

    public function iniciar() {

        $accion = isset($_GET['accion']) ? $_GET['accion'] : 'inicio';

        if ($accion === 'salir') {
            $this->cerrar_sesion();
            return;
        }

        if (empty($_SESSION['auth'])) {
            $this->login();
            return;
        }

        
        
        switch($accion) {
            case 'admin':
                if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
                    # code...
                    http_response_code(403);
                    exit('Acceso denegado');
                }
                require dirname(__DIR__) . '/vista/admin.php';
                break;

            default:
                require dirname(__DIR__) . '/vista/vista.php';
        }


        // $vista = (isset($_GET['vista']) && $_GET['vista'] === 'admin')
        //     ? '/vista/admin.php'
        //     : '/vista/vista.php';
        
        // mando a llamar la vista
        // require dirname(__DIR__) . $vista;
    }

    public function login() {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            if (isset($_POST['iniciar'])) {    
                session_regenerate_id(true);
                $_SESSION['auth'] = true;
                header('Location: index.php');
                exit;
            } else if (isset($_POST['admin-sesion'])) {
                session_regenerate_id(true);
                $_SESSION['auth'] = true;
                $_SESSION['rol']  = 'admin';
                header('Location: index.php?accion=admin');
                exit;
            }

            sleep(1);
            $error = 'error';
        }
        require dirname(__DIR__) . '/vista/login.php';
    }

    public function cerrar_sesion() {
        $_SESSION = array();
        session_destroy();
        header('Location: index.php');
        exit;
    }
}

 ?>