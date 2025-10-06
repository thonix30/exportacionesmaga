<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación del Sistema</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        .check-item {
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
            border-left: 4px solid #ccc;
        }
        .success {
            background: #d4edda;
            border-left-color: #28a745;
        }
        .error {
            background: #f8d7da;
            border-left-color: #dc3545;
        }
        .warning {
            background: #fff3cd;
            border-left-color: #ffc107;
        }
        .icon {
            font-weight: bold;
            margin-right: 10px;
        }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
        .solution {
            margin-top: 10px;
            padding: 10px;
            background: #e7f3ff;
            border-radius: 5px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Verificación del Sistema de Exportaciones</h1>
        
        <?php
        $allOk = true;
        
        // 1. Verificar PHP
        echo "<h2>1. Versión de PHP</h2>";
        echo "<div class='check-item success'>";
        echo "<span class='icon'>✅</span>";
        echo "PHP Version: " . phpversion();
        echo "</div>";
        
        // 2. Verificar PDO
        echo "<h2>2. Extensión PDO</h2>";
        if (extension_loaded('PDO')) {
            echo "<div class='check-item success'>";
            echo "<span class='icon'>✅</span>";
            echo "PDO está habilitado";
            echo "</div>";
        } else {
            $allOk = false;
            echo "<div class='check-item error'>";
            echo "<span class='icon'>❌</span>";
            echo "PDO NO está habilitado";
            echo "<div class='solution'><strong>Solución:</strong> Habilita PDO en php.ini</div>";
            echo "</div>";
        }
        
        // 3. Verificar PDO MySQL
        echo "<h2>3. Extensión PDO MySQL</h2>";
        if (extension_loaded('pdo_mysql')) {
            echo "<div class='check-item success'>";
            echo "<span class='icon'>✅</span>";
            echo "PDO MySQL está habilitado";
            echo "</div>";
        } else {
            $allOk = false;
            echo "<div class='check-item error'>";
            echo "<span class='icon'>❌</span>";
            echo "PDO MySQL NO está habilitado";
            echo "<div class='solution'>";
            echo "<strong>Solución:</strong><br>";
            echo "1. Abre tu php.ini: <code>" . php_ini_loaded_file() . "</code><br>";
            echo "2. Busca: <code>;extension=pdo_mysql</code><br>";
            echo "3. Quita el punto y coma: <code>extension=pdo_mysql</code><br>";
            echo "4. Reinicia Apache en XAMPP";
            echo "</div>";
            echo "</div>";
        }
        
        // 4. Verificar archivo config.php
        echo "<h2>4. Archivo config.php</h2>";
        if (file_exists('config.php')) {
            echo "<div class='check-item success'>";
            echo "<span class='icon'>✅</span>";
            echo "config.php existe";
            echo "</div>";
        } else {
            $allOk = false;
            echo "<div class='check-item error'>";
            echo "<span class='icon'>❌</span>";
            echo "config.php NO existe";
            echo "<div class='solution'><strong>Solución:</strong> Crea el archivo config.php en la carpeta del proyecto</div>";
            echo "</div>";
        }
        
        // 5. Verificar vendor/autoload.php
        echo "<h2>5. Dependencias de Composer</h2>";
        if (file_exists('vendor/autoload.php')) {
            echo "<div class='check-item success'>";
            echo "<span class='icon'>✅</span>";
            echo "vendor/autoload.php existe";
            echo "</div>";
        } else {
            $allOk = false;
            echo "<div class='check-item error'>";
            echo "<span class='icon'>❌</span>";
            echo "vendor/autoload.php NO existe";
            echo "<div class='solution'>";
            echo "<strong>Solución:</strong><br>";
            echo "Ejecuta en la terminal: <code>composer install</code>";
            echo "</div>";
            echo "</div>";
        }
        
        // 6. Verificar conexión a MySQL
        echo "<h2>6. Conexión a MySQL</h2>";
        if (extension_loaded('pdo_mysql')) {
            try {
                require_once 'config.php';
                $conn = getConnection();
                echo "<div class='check-item success'>";
                echo "<span class='icon'>✅</span>";
                echo "Conexión exitosa a la base de datos 'exportaciones_db'";
                echo "</div>";
                
                // 7. Verificar tabla
                echo "<h2>7. Tabla exportaciones</h2>";
                try {
                    $stmt = $conn->query("SELECT COUNT(*) as total FROM exportaciones");
                    $result = $stmt->fetch();
                    echo "<div class='check-item success'>";
                    echo "<span class='icon'>✅</span>";
                    echo "La tabla 'exportaciones' existe. Registros actuales: " . $result['total'];
                    echo "</div>";
                } catch (Exception $e) {
                    $allOk = false;
                    echo "<div class='check-item error'>";
                    echo "<span class='icon'>❌</span>";
                    echo "La tabla 'exportaciones' NO existe";
                    echo "<div class='solution'>";
                    echo "<strong>Solución:</strong><br>";
                    echo "1. Abre phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a><br>";
                    echo "2. Selecciona la base de datos 'exportaciones_db'<br>";
                    echo "3. Ve a la pestaña SQL<br>";
                    echo "4. Ejecuta el script database.sql";
                    echo "</div>";
                    echo "</div>";
                }
                
            } catch (Exception $e) {
                $allOk = false;
                echo "<div class='check-item error'>";
                echo "<span class='icon'>❌</span>";
                echo "Error de conexión: " . $e->getMessage();
                
                if (strpos($e->getMessage(), 'Unknown database') !== false) {
                    echo "<div class='solution'>";
                    echo "<strong>Solución:</strong><br>";
                    echo "1. Abre phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a><br>";
                    echo "2. Crea una nueva base de datos llamada: <code>exportaciones_db</code><br>";
                    echo "3. Cotejamiento: <code>utf8mb4_unicode_ci</code><br>";
                    echo "4. Ejecuta el script database.sql";
                    echo "</div>";
                } else if (strpos($e->getMessage(), 'could not find driver') !== false) {
                    echo "<div class='solution'>";
                    echo "<strong>Solución:</strong> PDO MySQL no está habilitado (ver punto 3 arriba)";
                    echo "</div>";
                } else {
                    echo "<div class='solution'>";
                    echo "<strong>Solución:</strong> Verifica que MySQL esté iniciado en XAMPP";
                    echo "</div>";
                }
                echo "</div>";
            }
        } else {
            $allOk = false;
            echo "<div class='check-item warning'>";
            echo "<span class='icon'>⚠️</span>";
            echo "No se puede verificar (PDO MySQL no está habilitado)";
            echo "</div>";
        }
        
        // Resumen final
        echo "<hr>";
        echo "<h2>📋 Resumen</h2>";
        if ($allOk) {
            echo "<div class='check-item success'>";
            echo "<span class='icon'>✅</span>";
            echo "<strong>¡Todo está configurado correctamente!</strong><br>";
            echo "Tu sistema debería funcionar sin problemas.<br>";
            echo "<a href='index.php' style='display: inline-block; margin-top: 10px; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;'>Ir al Sistema</a>";
            echo "</div>";
        } else {
            echo "<div class='check-item error'>";
            echo "<span class='icon'>❌</span>";
            echo "<strong>Hay problemas que debes solucionar</strong><br>";
            echo "Revisa los errores marcados arriba y sigue las soluciones propuestas.";
            echo "</div>";
        }
        ?>
        
        <hr>
        <p style="text-align: center; color: #666; margin-top: 20px;">
            <small>Actualiza esta página después de hacer cambios</small>
        </p>
    </div>
</body>
</html>