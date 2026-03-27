<?php
class HomeController
{
    public function __construct()
    {
        // Validar sesión
        if (!isset($_SESSION['id_user'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    public function index()
    {
        // Preparar datos
        $data = [
            'title' => 'Inicio - SICOPA',
            'first_name' => $_SESSION['first_name'],
            'last_name' => $_SESSION['last_name'] ?? '',
            'profile_photo' => $_SESSION['profile_photo'] ?? null
        ];
        // Renderizar vistas
        require_once 'app/views/layouts/header.php';
        require_once 'app/views/home/home.php';
        require_once 'app/views/layouts/footer.php';
    }
}
