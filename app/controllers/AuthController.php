<?php
require_once 'app/models/User.php';

class AuthController
{
    private $userModel;

    public function __construct()
    {
        // Instanciar modelo
        $this->userModel = new User();
    }

    // Mostrar login
    public function login($error = '')
    {
        // Validar sesión
        if (isset($_SESSION['id_user'])) {
            header('Location: ' . BASE_URL . '/home');
            exit;
        }

        $data = [
            'title' => 'Iniciar sesión - SICOPA',
            'error' => $error
        ];

        // Renderizar vistas
        require_once 'app/views/layouts/header.php';
        require_once 'app/views/auth/login.php';
        require_once 'app/views/layouts/footer.php';
    }

    // Mostrar registro
    public function register($error = '')
    {
        // Validar sesión
        if (isset($_SESSION['id_user'])) {
            header('Location: ' . BASE_URL . '/home');
            exit;
        }

        $data = [
            'title' => 'Registro de usuario - SICOPA',
            'error' => $error
        ];

        require_once 'app/views/layouts/header.php';
        require_once 'app/views/auth/register.php';
        require_once 'app/views/layouts/footer.php';
    }

    // Procesar login
    public function processLogin()
    {
        // Validar método
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
            $password = trim($_POST['password']);
            if (empty($email) || empty($password)) {
                return $this->login('Por favor llene todos los campos.');
            }
            // Buscar usuario
            $user = $this->userModel->findByEmail($email);
            if ($user) {
                // Validar contraseña
                if (password_verify($password, $user['password'])) {
                    // Validar estado
                    if ($user['status'] == 1) {
                        // Asignar sesión
                        $_SESSION['id_user'] = $user['id_user'];
                        $_SESSION['first_name'] = $user['first_name'];
                        $_SESSION['last_name'] = $user['last_name'];
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['profile_photo'] = $user['profile_photo'];
                        // Redirigir inicio
                        header('Location: ' . BASE_URL . '/home');
                        exit;
                    } else {
                        return $this->login('El usuario está inactivo.');
                    }
                } else {
                    return $this->login('Correo o contraseña incorrectos.');
                }
            } else {
                // Denegar acceso
                return $this->login('Correo o contraseña incorrectos.');
            }
        } else {
            // Rechazar GET
            header('Location: ' . BASE_URL . '/login');
        }
    }



    // Procesar registro
    public function processRegister()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'first_name' => trim($_POST['first_name']),
                'last_name' => trim($_POST['last_name']),
                'email' => filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL),
                'password' => trim($_POST['password'])
            ];
            // Validar correo único
            if ($this->userModel->findByEmail($data['email'])) {
                return $this->register('El correo electrónico ya está registrado.');
            }
            // Validar contraseña
            if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{6,}$/", $data['password'])) {
                return $this->register('La contraseña no cumple los requisitos de seguridad.');
            }
            // Encriptar contraseña
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            // Insertar datos
            if ($this->userModel->createUser($data)) {
                // Confirmar éxito
                header('Location: ' . BASE_URL . '/login');
                exit;
            } else {
                return $this->register('Ocurrió un error en el servidor al intentar registrar.');
            }

        } else {
            header('Location: ' . BASE_URL . '/register');
        }
    }
    // Cerrar sesión
    public function logout()
    {
        session_unset(); // Limpiar datos
        session_destroy(); // Destruir sesión
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}
