<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'exportaciones_db');

// Crear conexión
function getConnection() {
    try {
        $conn = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $conn;
    } catch(PDOException $e) {
        // Si la base de datos no existe, dar un mensaje más claro
        if (strpos($e->getMessage(), 'Unknown database') !== false) {
            throw new Exception("La base de datos 'exportaciones_db' no existe. Por favor créala en phpMyAdmin.");
        }
        
        // Si no puede conectar a MySQL
        if (strpos($e->getMessage(), 'Connection refused') !== false || 
            strpos($e->getMessage(), 'could not find driver') !== false) {
            throw new Exception("No se puede conectar a MySQL. Verifica que MySQL esté iniciado en XAMPP y que PDO esté habilitado.");
        }
        
        throw new Exception("Error de conexión: " . $e->getMessage());
    }
}

// Configuración general
date_default_timezone_set('America/Guatemala');

// Tamaño máximo de archivo (50MB)
ini_set('upload_max_filesize', '50M');
ini_set('post_max_size', '50M');
ini_set('max_execution_time', '300');
ini_set('memory_limit', '256M');
?>