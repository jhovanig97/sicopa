<?php
class Router
{
    public function __construct()
    {
        $url = $this->getUrl();        // Obtener URL
        $ruta = empty($url) ? 'login' : strtolower($url[0]);// Asignar ruta predeterminada
        // Analizar ruta
        switch ($ruta) {
            case 'login':
                require_once 'app/controllers/AuthController.php';
                $controlador = new AuthController();
                $controlador->login();
                break;
            case 'register':
                require_once 'app/controllers/AuthController.php';
                $controlador = new AuthController();
                $controlador->register();
                break;
            case 'process_login':
                require_once 'app/controllers/AuthController.php';
                $controlador = new AuthController();
                $controlador->processLogin();
                break;
            case 'process_register':
                require_once 'app/controllers/AuthController.php';
                $controlador = new AuthController();
                $controlador->processRegister();
                break;
            case 'logout':
                require_once 'app/controllers/AuthController.php';
                $controlador = new AuthController();
                $controlador->logout();
                break;
            case 'profile':
                require_once 'app/controllers/ProfileController.php';
                $controlador = new ProfileController();
                $controlador->edit();
                break;
            case 'update_profile':
                require_once 'app/controllers/ProfileController.php';
                $controlador = new ProfileController();
                $controlador->update();
                break;
            case 'home':
                require_once 'app/controllers/HomeController.php';
                $controlador = new HomeController();
                $controlador->index();
                break;
            default:
                // Manejar error 404
                require_once 'app/controllers/AuthController.php';
                $controlador = new AuthController();
                $controlador->login();
                break;
        }
    }

    // Limpiar URL
    private function getUrl()
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/'); // Eliminar diagonal final
            $url = filter_var($url, FILTER_SANITIZE_URL); // Limpiar caracteres
            $url = explode('/', $url); // Separar segmentos
            return $url;
        }
        return '';
    }
}
