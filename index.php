<?php
// Iniciar sesión
session_start();

// Cargar configuración
require_once 'app/config/config.php';

// Cargar base MVC
require_once 'app/core/Database.php';
require_once 'app/core/Router.php';

// Iniciar aplicación
$router = new Router();
