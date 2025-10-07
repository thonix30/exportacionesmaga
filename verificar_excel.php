<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!file_exists('vendor/autoload.php')) {
    die('<h2>❌ Error: vendor/autoload.php no existe</h2><p>Ejecuta: composer install</p>');
}

require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['excel_file'])) {
    $file = $_FILES['excel_file'];
    
    try {
        $spreadsheet = IOFactory::load($file['tmp_name']);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();
        
        echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; max-width: 1400px; margin: 0 auto; }
        h2 { color: #333; border-bottom: 3px solid #667eea; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 13px; }
        th { background: #667eea; color: white; padding: 12px; text-align: left; position: sticky; top: 0; }
        td { padding: 10px; border: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9f9f9; }
        .index { background: #fef3c7; font-weight: bold; }
        .mapeo { background: #e7f3ff; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #2196F3; }
        .codigo { background: #f4f4f4; padding: 20px; border-radius: 8px; font-family: monospace; font-size: 12px; white-space: pre; overflow-x: auto; }
        .warning { background: #fff3cd; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107; margin: 20px 0; }
        .success { background: #d4edda; padding: 15px; border-radius: 8px; border-left: 4px solid #28a745; margin: 20px 0; }
        </style></head><body><div class='container'>";
        
        echo "<h2>✅ Archivo Excel Analizado: " . htmlspecialchars($file['name'] ?? 'archivo.xlsx') . "</h2>";
        
        // Mostrar encabezados con índices
        echo "<h3>📋 Encabezados del Excel (con índices)</h3>";
        echo "<table><tr><th>Índice</th><th>Nombre de Columna</th></tr>";
        
        foreach ($rows[0] as $index => $header) {
            $headerValue = $header ?? '';
            echo "<tr class='index'>";
            echo "<td><strong>\$row[$index]</strong></td>";
            echo "<td><strong>" . htmlspecialchars($headerValue) . "</strong></td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Mostrar primeros 5 registros completos
        echo "<h3>📊 Primeros 5 Registros Completos</h3>";
        echo "<div style='overflow-x: auto;'>";
        echo "<table>";
        
        // Encabezados
        echo "<tr>";
        foreach ($rows[0] as $index => $header) {
            $headerValue = $header ?? '';
            echo "<th>[$index]<br>" . htmlspecialchars($headerValue) . "</th>";
        }
        echo "</tr>";
        
        // Datos (máximo 5 filas)
        for ($i = 1; $i < min(6, count($rows)); $i++) {
            echo "<tr>";
            foreach ($rows[$i] as $index => $cell) {
                $cellValue = $cell ?? '';
                echo "<td>" . htmlspecialchars(strval($cellValue)) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table></div>";
        
        // Generar mapeo correcto
        echo "<div class='mapeo'>";
        echo "<h3>🔧 MAPEO CORRECTO para procesar_excel.php</h3>";
        echo "<p><strong>Basado en tu Excel, este es el código que debes copiar:</strong></p>";
        echo "<div class='codigo'>";
        
        echo "\$stmt->execute([\n";
        
        $mapeo = [];
        
        foreach ($rows[0] as $index => $header) {
            $headerValue = strval($header ?? '');
            $header_lower = strtolower(trim($headerValue));
            $campo_detectado = 'desconocido';
            
            // Detectar el campo - usando strlen para evitar errores con null
            if (strlen($headerValue) > 0) {
                if (stripos($headerValue, 'Nombre') !== false && stripos($headerValue, 'Empresa') !== false) {
                    $campo_detectado = 'nombre_empresa';
                } elseif (stripos($headerValue, 'Certificado') !== false) {
                    $campo_detectado = 'certificado';
                } elseif (stripos($headerValue, 'Fecha') !== false && stripos($headerValue, 'emision') !== false) {
                    $campo_detectado = 'fecha_emision';
                } elseif (stripos($headerValue, 'Categor') !== false) {
                    $campo_detectado = 'categoria_producto';
                } elseif (stripos($headerValue, 'Pa') !== false && stripos($headerValue, 'destino') !== false) {
                    $campo_detectado = 'pais_destino';
                } elseif (stripos($headerValue, 'Producto') !== false && $campo_detectado === 'desconocido') {
                    $campo_detectado = 'producto';
                } elseif (stripos($headerValue, 'Peso') !== false) {
                    $campo_detectado = 'peso_neto';
                } elseif (stripos($headerValue, 'Valor FOB') !== false || stripos($headerValue, 'FOB') !== false) {
                    $campo_detectado = 'valor_fob';
                } elseif (stripos($headerValue, 'Observacion') !== false) {
                    $campo_detectado = 'observaciones';
                } elseif (stripos($headerValue, 'Destinatario') !== false) {
                    $campo_detectado = 'destinatario';
                } elseif (stripos($headerValue, 'Aduana') !== false) {
                    $campo_detectado = 'aduana';
                } elseif (stripos($headerValue, 'Emisor') !== false) {
                    $campo_detectado = 'emisor';
                }
            }
            
            $mapeo[$index] = $campo_detectado;
            
            // Generar código según el tipo de campo
            if ($campo_detectado === 'fecha_emision') {
                $conversion = "\$fechaFormateada";
            } elseif ($campo_detectado === 'peso_neto' || $campo_detectado === 'valor_fob') {
                $conversion = "floatval(\$row[$index] ?? 0)";
            } else {
                $conversion = "trim(\$row[$index] ?? '')";
            }
            
            echo "    $conversion,  // $campo_detectado ← \$row[$index] = \"" . htmlspecialchars($headerValue) . "\"\n";
        }
        
        echo "]);\n";
        echo "</div>";
        echo "</div>";
        
        // Verificar si todos los campos fueron detectados
        $campos_requeridos = [
            'nombre_empresa', 'certificado', 'fecha_emision', 'categoria_producto',
            'pais_destino', 'producto', 'peso_neto', 'valor_fob',
            'observaciones', 'destinatario', 'aduana', 'emisor'
        ];
        
        $campos_detectados = array_values($mapeo);
        $campos_faltantes = array_diff($campos_requeridos, $campos_detectados);
        
        if (empty($campos_faltantes)) {
            echo "<div class='success'>";
            echo "<h3>✅ ¡Perfecto! Todos los campos fueron detectados</h3>";
            echo "<p>Los 12 campos necesarios están presentes en tu Excel.</p>";
            echo "</div>";
        } else {
            echo "<div class='warning'>";
            echo "<h3>⚠️ Advertencia: Campos no detectados automáticamente</h3>";
            echo "<p>No pude detectar estos campos en tu Excel:</p>";
            echo "<ul>";
            foreach ($campos_faltantes as $campo) {
                echo "<li><strong>$campo</strong></li>";
            }
            echo "</ul>";
            echo "<p><strong>Posibles razones:</strong></p>";
            echo "<ul>";
            echo "<li>El nombre de la columna en el Excel es diferente al esperado</li>";
            echo "<li>La columna está vacía o no existe</li>";
            echo "<li>Hay un error tipográfico en el encabezado</li>";
            echo "</ul>";
            echo "<p>Revisa manualmente el mapeo de arriba y ajusta los índices si es necesario.</p>";
            echo "</div>";
        }
        
        echo "<div class='mapeo'>";
        echo "<h3>📝 Instrucciones para aplicar el mapeo:</h3>";
        echo "<ol style='line-height: 1.8;'>";
        echo "<li><strong>Copia</strong> el código del recuadro gris de arriba (el que empieza con <code>\$stmt->execute([</code>)</li>";
        echo "<li><strong>Abre</strong> tu archivo <code>procesar_excel.php</code></li>";
        echo "<li><strong>Busca</strong> la línea que dice <code>\$resultado = \$stmt->execute([</code> (aproximadamente línea 276)</li>";
        echo "<li><strong>Reemplaza</strong> todo el array (desde <code>[</code> hasta el <code>])</code>) con el código copiado</li>";
        echo "<li><strong>Guarda</strong> el archivo</li>";
        echo "<li><strong>Ejecuta</strong> este SQL en phpMyAdmin: <code>TRUNCATE TABLE exportaciones;</code></li>";
        echo "<li><strong>Carga</strong> tu Excel de nuevo en el sistema</li>";
        echo "<li><strong>Verifica</strong> que los datos ahora estén en los campos correctos</li>";
        echo "</ol>";
        echo "</div>";
        
        // Mostrar un ejemplo de cómo se verían los datos
        if (count($rows) > 1) {
            echo "<div class='success'>";
            echo "<h3>👀 Vista previa: Cómo se verá el primer registro</h3>";
            echo "<table><tr><th>Campo en BD</th><th>Valor del Excel</th></tr>";
            
            foreach ($mapeo as $index => $campo) {
                $valor = $rows[1][$index] ?? '';
                echo "<tr>";
                echo "<td><strong>$campo</strong></td>";
                echo "<td>" . htmlspecialchars(strval($valor)) . "</td>";
                echo "</tr>";
            }
            
            echo "</table>";
            echo "</div>";
        }
        
        echo "<a href='verificar_excel.php' style='display: inline-block; margin-top: 20px; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 8px;'>← Analizar otro archivo</a>";
        
        echo "</div></body></html>";
        
    } catch (Exception $e) {
        echo "<!DOCTYPE html><html><head><meta charset='UTF-8'></head><body>";
        echo "<div style='max-width: 800px; margin: 50px auto; padding: 30px; background: white; border-radius: 10px;'>";
        echo "<h2 style='color: #dc3545;'>❌ Error al leer el archivo:</h2>";
        echo "<p style='color: #666; font-size: 16px;'>" . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<h3>Detalles técnicos:</h3>";
        echo "<pre style='background: #f4f4f4; padding: 15px; border-radius: 5px; overflow-x: auto;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
        echo "<a href='verificar_excel.php' style='display: inline-block; margin-top: 20px; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 8px;'>← Volver a intentar</a>";
        echo "</div></body></html>";
    }
    
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar Orden de Columnas Excel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: white;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 32px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 16px;
        }
        .info-box {
            background: #e7f3ff;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #2196F3;
            margin: 25px 0;
        }
        .info-box h3 {
            color: #1976D2;
            margin-bottom: 10px;
        }
        .upload-area {
            background: #f9fafb;
            padding: 40px;
            border: 3px dashed #667eea;
            border-radius: 15px;
            text-align: center;
            margin: 30px 0;
            transition: all 0.3s ease;
        }
        .upload-area:hover {
            border-color: #5568d3;
            background: #f0f4ff;
        }
        .upload-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        input[type="file"] {
            display: none;
        }
        .file-label {
            display: inline-block;
            padding: 15px 40px;
            background: #667eea;
            color: white;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .file-label:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .file-name {
            margin-top: 15px;
            color: #666;
            font-size: 14px;
            min-height: 20px;
        }
        button {
            background: #10b981;
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s ease;
        }
        button:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.4);
        }
        button:disabled {
            background: #d1d5db;
            cursor: not-allowed;
            transform: none;
        }
        .steps {
            background: #fff3cd;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #ffc107;
            margin-top: 25px;
        }
        .steps h3 {
            color: #f59e0b;
            margin-bottom: 15px;
        }
        .steps ol {
            margin-left: 20px;
        }
        .steps li {
            margin: 8px 0;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Verificar Columnas del Excel</h1>
        <p class="subtitle">Herramienta de diagnóstico para mapeo correcto</p>
        
        <div class="info-box">
            <h3>📌 ¿Para qué sirve esto?</h3>
            <p>Esta herramienta analizará tu archivo Excel y te mostrará el <strong>orden exacto</strong> de las columnas, más el código correcto para copiar en <code>procesar_excel.php</code></p>
        </div>
        
        <form method="POST" enctype="multipart/form-data" id="uploadForm">
            <div class="upload-area">
                <div class="upload-icon">📊</div>
                <h3 style="margin-bottom: 10px;">Sube tu archivo Excel</h3>
                <p style="color: #666; margin-bottom: 20px;">Selecciona el mismo archivo que usas para cargar datos</p>
                
                <input type="file" name="excel_file" id="excelFile" accept=".xlsx,.xls" required onchange="showFileName()">
                <label for="excelFile" class="file-label">📁 Seleccionar Archivo</label>
                <div class="file-name" id="fileName"></div>
            </div>
            
            <button type="submit" id="analyzeBtn" disabled>🚀 Analizar Archivo</button>
        </form>
        
        <div class="steps">
            <h3>📝 Pasos a seguir:</h3>
            <ol>
                <li>Sube tu archivo Excel arriba</li>
                <li>Revisa el mapeo que te muestra</li>
                <li>Copia el código generado</li>
                <li>Pégalo en <code>procesar_excel.php</code></li>
                <li>Limpia la base de datos</li>
                <li>Carga los datos de nuevo</li>
            </ol>
        </div>
    </div>
    
    <script>
        function showFileName() {
            const input = document.getElementById('excelFile');
            const fileNameDiv = document.getElementById('fileName');
            const btn = document.getElementById('analyzeBtn');
            
            if (input.files.length > 0) {
                fileNameDiv.textContent = '✅ ' + input.files[0].name;
                fileNameDiv.style.color = '#10b981';
                fileNameDiv.style.fontWeight = '600';
                btn.disabled = false;
            } else {
                fileNameDiv.textContent = '';
                btn.disabled = true;
            }
        }
    </script>
</body>
</html>