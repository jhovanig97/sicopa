<?php
// Conectar a base de datos
class Database
{
    public static function conectar()
    {
        try {
            // Instanciar conexión
            $conexion = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
            // Configurar errores
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conexion;
        } catch (PDOException $e) {
            // Mostrar error crítico
            die("Error crítico al conectar con la base de datos: " . $e->getMessage());
        }
    }
}
