<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug - Sistema de Exportaciones</title>
    <style>
        body { font-family: Arial; max-width: 1000px; margin: 20px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #667eea; padding-bottom: 10px; }
        .check { padding: 15px; margin: 10px 0; border-radius: 5px; border-left: 4px solid #ccc; }
        .success { background: #d4edda; border-left-color: #28a745; }
        .error { background: #f8d7da; border-left-color: #dc3545; }
        .warning { background: #fff3cd; border-left-color: #ffc107; }
        .info { background: #d1ecf1; border-left-color: #17a2b8; }
        code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; font-family: monospace; }
        pre { background: #f4f4f4; padding: 15px; border-radius: 5px; overflow-x: auto; }
        .solution { margin-top: 10px; padding: 10px; background: #e7f3ff; border-radius: 5px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Debug del Sistema</h1>
        <p>Esta página te mostrará exactamente qué está causando el error.</p>
        
        <?php
        $allOk = true;
        
        // 1. PHP Version
        echo "<h2>1. Versión de PHP</h2>";
        echo "<div class='check success'>✅ PHP " . phpversion() . "</div>";
        
        // 2. Extensiones
        echo "<h2>2. Extensiones Requeridas</h2>";
        
        $requiredExtensions = ['PDO', 'pdo_mysql', 'zip', 'xml', 'xmlreader', 'xmlwriter', 'gd'];
        foreach ($requiredExtensions as $ext) {
            if (extension_loaded($ext)) {
                echo "<div class='check success'>✅ $ext está habilitado</div>";
            } else {
                $allOk = false;
                echo "<div class='check error'>❌ $ext NO está habilitado";
                echo "<div class='solution'><strong>Solución:</strong> Habilita extension=$ext en php.ini</div>";
                echo "</div>";
            }
        }
        
        // 3. Archivos del proyecto
        echo "<h2>3. Archivos del Proyecto</h2>";
        
        $requiredFiles = ['config.php', 'index.php', 'api.php', 'procesar_excel.php', 'styles.css', 'script.js'];
        foreach ($requiredFiles as $file) {
            if (file_exists($file)) {
                echo "<div class='check success'>✅ $file existe</div>";
            } else {
                $allOk = false;
                echo "<div class='check error'>❌ $file NO existe</div>";
            }
        }
        
        // 4. Vendor/autoload
        echo "<h2>4. Composer y PhpSpreadsheet</h2>";
        
        if (file_exists('vendor/autoload.php')) {
            echo "<div class='check success'>✅ vendor/autoload.php existe</div>";
            
            require_once 'vendor/autoload.php';
            
            if (class_exists('PhpOffice\PhpSpreadsheet\IOFactory')) {
                echo "<div class='check success'>✅ PhpSpreadsheet está instalado</div>";
            } else {
                $allOk = false;
                echo "<div class='check error'>❌ PhpSpreadsheet NO está disponible</div>";
            }
        } else {
            $allOk = false;
            echo "<div class='check error'>❌ vendor/autoload.php NO existe";
            echo "<div class='solution'>";
            echo "<strong>Solución:</strong><br>";
            echo "Ejecuta en la terminal:<br>";
            echo "<code>cd " . __DIR__ . "</code><br>";
            echo "<code>composer install</code>";
            echo "</div></div>";
        }
        
        // 5. Conexión a la base de datos
        echo "<h2>5. Base de Datos</h2>";
        
        if (file_exists('config.php')) {
            try {
                require_once 'config.php';
                $conn = getConnection();
                echo "<div class='check success'>✅ Conexión a MySQL exitosa</div>";
                
                // Verificar tabla
                try {
                    $stmt = $conn->query("SELECT COUNT(*) as total FROM exportaciones");
                    $result = $stmt->fetch();
                    echo "<div class='check success'>✅ Tabla 'exportaciones' existe (Registros: {$result['total']})</div>";
                } catch (Exception $e) {
                    $allOk = false;
                    echo "<div class='check error'>❌ Tabla 'exportaciones' NO existe";
                    echo "<div class='solution'>";
                    echo "<strong>Solución:</strong><br>";
                    echo "1. Abre <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a><br>";
                    echo "2. Selecciona la base de datos 'exportaciones_db'<br>";
                    echo "3. Ejecuta el script database.sql";
                    echo "</div></div>";
                }
                
            } catch (Exception $e) {
                $allOk = false;
                echo "<div class='check error'>❌ Error de conexión: " . $e->getMessage();
                echo "<div class='solution'>";
                echo "<strong>Solución:</strong><br>";
                if (strpos($e->getMessage(), 'Unknown database') !== false) {
                    echo "1. Abre <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a><br>";
                    echo "2. Crea una base de datos llamada: <code>exportaciones_db</code><br>";
                    echo "3. Ejecuta el script database.sql";
                } else {
                    echo "Verifica que MySQL esté iniciado en XAMPP";
                }
                echo "</div></div>";
            }
        }
        
        // 6. Configuración PHP
        echo "<h2>6. Configuración PHP</h2>";
        
        $configs = [
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
            'max_execution_time' => ini_get('max_execution_time'),
            'memory_limit' => ini_get('memory_limit')
        ];
        
        echo "<div class='check info'>";
        echo "<strong>Configuración actual:</strong><br>";
        foreach ($configs as $key => $value) {
            echo "$key: <code>$value</code><br>";
        }
        echo "</div>";
        
        // 7. Test de carga de archivo
        echo "<h2>7. Probar Carga de Archivo</h2>";
        echo "<div class='check info'>";
        echo "<strong>Prueba subir un archivo aquí:</strong>";
        echo "<form action='test_upload.php' method='POST' enctype='multipart/form-data' style='margin-top: 10px;'>";
        echo "<input type='file' name='test_file' accept='.xlsx,.xls'>";
        echo "<button type='submit' style='margin-left: 10px; padding: 5px 15px;'>Probar</button>";
        echo "</form>";
        echo "</div>";
        
        // 8. Logs de PHP
        echo "<h2>8. PHP Info</h2>";
        echo "<div class='check info'>";
        echo "php.ini ubicación: <code>" . php_ini_loaded_file() . "</code><br>";
        echo "Directorio temporal: <code>" . sys_get_temp_dir() . "</code><br>";
        echo "Directorio actual: <code>" . __DIR__ . "</code>";
        echo "</div>";
        
        // Resumen
        echo "<hr><h2>📋 Resumen</h2>";
        
        if ($allOk) {
            echo "<div class='check success'>";
            echo "✅ <strong>Todo está configurado correctamente</strong><br>";
            echo "Tu sistema debería funcionar. Si aún tienes errores, revisa el archivo de logs.";
            echo "</div>";
        } else {
            echo "<div class='check error'>";
            echo "❌ <strong>Hay problemas que debes solucionar</strong><br>";
            echo "Revisa los errores marcados arriba.";
            echo "</div>";
        }
        
        // Test directo del procesador
        echo "<hr><h2>9. Test del Procesador</h2>";
        echo "<div class='check info'>";
        echo "<strong>Probar procesar_excel.php directamente:</strong><br>";
        echo "<a href='test_procesar.php' target='_blank'>Hacer test de procesar_excel.php</a>";
        echo "</div>";
        ?>
        
    </div>
</body>
</html>