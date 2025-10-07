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
        
        echo "<!DOCTYPE html><html><head><meta charset='UTF-8'>";
        echo "<style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; max-width: 1600px; margin: 0 auto; }
        h2 { color: #333; border-bottom: 3px solid #667eea; padding-bottom: 10px; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 12px; }
        th { background: #667eea; color: white; padding: 10px; text-align: left; position: sticky; top: 0; }
        td { padding: 8px; border: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9f9f9; }
        .header-row { background: #fef3c7 !important; font-weight: bold; }
        .error { background: #fee2e2; }
        .success { background: #d1fae5; }
        .warning { background: #fef3c7; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #f59e0b; }
        .comparison { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0; }
        .col { background: #f9fafb; padding: 15px; border-radius: 8px; }
        .col h4 { margin-bottom: 10px; color: #667eea; }
        .val { background: white; padding: 8px; margin: 5px 0; border-radius: 4px; border-left: 3px solid #667eea; }
        </style></head><body><div class='container'>";
        
        echo "<h1>🔍 Debug: Comparación Excel vs Base de Datos</h1>";
        echo "<p style='color: #666; margin-bottom: 20px;'>Archivo: <strong>" . htmlspecialchars($file['name']) . "</strong></p>";
        
        // Mostrar encabezados del Excel
        echo "<h2>📋 Paso 1: Encabezados del Excel (orden original)</h2>";
        echo "<table><tr><th>Índice</th><th>Columna Excel</th></tr>";
        foreach ($rows[0] as $index => $header) {
            echo "<tr class='header-row'>";
            echo "<td><strong>\$row[$index]</strong></td>";
            echo "<td>" . htmlspecialchars($header ?? '') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Mostrar cómo se está mapeando actualmente
        echo "<h2>🔧 Paso 2: Mapeo ACTUAL en procesar_excel.php</h2>";
        echo "<div class='warning'>";
        echo "<strong>⚠️ Este es el mapeo que está usando tu código actual:</strong>";
        echo "<table style='margin-top: 10px;'>";
        echo "<tr><th>Campo BD</th><th>Lee de</th><th>Valor Ejemplo</th></tr>";
        
        $mapeoActual = [
            'nombre_empresa' => 0,
            'certificado' => 1,
            'fecha_emision' => 2,
            'categoria_producto' => 3,
            'pais_destino' => 4,
            'producto' => 5,
            'peso_neto' => 6,
            'valor_fob' => 7,
            'observaciones' => 8,
            'destinatario' => 9,
            'aduana' => 10,
            'emisor' => 11
        ];
        
        foreach ($mapeoActual as $campo => $index) {
            $valorEjemplo = $rows[1][$index] ?? 'N/A';
            $headerExcel = $rows[0][$index] ?? 'N/A';
            
            // Marcar si hay problema
            $esProblema = false;
            if ($campo === 'fecha_emision' && !is_numeric($valorEjemplo) && strpos($valorEjemplo, '/') === false && strpos($valorEjemplo, '-') === false) {
                $esProblema = true;
            }
            if (($campo === 'peso_neto' || $campo === 'valor_fob') && !is_numeric($valorEjemplo)) {
                $esProblema = true;
            }
            
            $rowClass = $esProblema ? 'error' : '';
            
            echo "<tr class='$rowClass'>";
            echo "<td><strong>$campo</strong></td>";
            echo "<td>\$row[$index] = \"$headerExcel\"</td>";
            echo "<td>" . htmlspecialchars(strval($valorEjemplo)) . ($esProblema ? " ❌" : " ✓") . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
        
        // Comparar los primeros 3 registros
        echo "<h2>📊 Paso 3: Primeros 3 Registros - Comparación</h2>";
        
        for ($i = 1; $i <= min(3, count($rows) - 1); $i++) {
            echo "<h3 style='color: #667eea; margin-top: 20px;'>Registro #$i</h3>";
            echo "<div class='comparison'>";
            
            // Columna 1: Datos del Excel
            echo "<div class='col'>";
            echo "<h4>📄 Datos en el Excel (raw)</h4>";
            foreach ($rows[$i] as $index => $value) {
                $header = $rows[0][$index] ?? "Columna $index";
                echo "<div class='val'>";
                echo "<strong>[$index] $header:</strong><br>";
                echo htmlspecialchars(strval($value ?? ''));
                echo "</div>";
            }
            echo "</div>";
            
            // Columna 2: Cómo se guardará en BD
            echo "<div class='col'>";
            echo "<h4>💾 Cómo se guardaría en la BD</h4>";
            
            $row = $rows[$i];
            
            foreach ($mapeoActual as $campo => $index) {
                $valor = $row[$index] ?? '';
                
                // Simular conversión
                if ($campo === 'fecha_emision') {
                    if (is_numeric($valor)) {
                        $dateObj = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);
                        $valorConvertido = $dateObj->format('Y-m-d');
                    } else {
                        $valorConvertido = date('Y-m-d', strtotime(str_replace('/', '-', $valor)));
                    }
                } elseif ($campo === 'peso_neto' || $campo === 'valor_fob') {
                    $valorConvertido = floatval($valor);
                } else {
                    $valorConvertido = trim($valor);
                }
                
                // Detectar problemas
                $hayProblema = false;
                if ($campo === 'certificado' && !is_numeric($valor)) $hayProblema = true;
                if ($campo === 'peso_neto' && floatval($valor) == 0) $hayProblema = true;
                if ($campo === 'valor_fob' && floatval($valor) == 0) $hayProblema = true;
                
                $clase = $hayProblema ? 'error' : 'success';
                
                echo "<div class='val' style='border-left-color: " . ($hayProblema ? '#ef4444' : '#10b981') . ";'>";
                echo "<strong>$campo:</strong><br>";
                echo htmlspecialchars(strval($valorConvertido));
                echo $hayProblema ? " ❌ PROBLEMA" : " ✓";
                echo "</div>";
            }
            echo "</div>";
            
            echo "</div>"; // fin comparison
        }
        
        // Diagnóstico
        echo "<h2>🔴 Paso 4: PROBLEMAS DETECTADOS</h2>";
        echo "<div class='warning'>";
        
        $problemas = [];
        
        // Verificar certificado
        $certValue = $rows[1][1] ?? '';
        if (!is_numeric($certValue)) {
            $problemas[] = "<strong>Certificado:</strong> Se espera un número pero se está leyendo: \"$certValue\". Esto sugiere que la columna Certificado NO está en el índice [1].";
        }
        
        // Verificar peso
        $pesoValue = $rows[1][6] ?? '';
        if (!is_numeric($pesoValue) || floatval($pesoValue) == 0) {
            $problemas[] = "<strong>Peso Neto:</strong> Se espera un número pero se está leyendo: \"$pesoValue\". La columna Peso NO está en el índice [6].";
        }
        
        // Verificar valor FOB
        $fobValue = $rows[1][7] ?? '';
        if (!is_numeric($fobValue) || floatval($fobValue) < 100) {
            $problemas[] = "<strong>Valor FOB:</strong> Se espera un número mayor pero se está leyendo: \"$fobValue\". La columna Valor FOB NO está en el índice [7].";
        }
        
        if (count($problemas) > 0) {
            echo "<h3 style='color: #dc3545;'>❌ Se encontraron " . count($problemas) . " problemas:</h3>";
            echo "<ul>";
            foreach ($problemas as $problema) {
                echo "<li style='margin: 10px 0;'>$problema</li>";
            }
            echo "</ul>";
            
            echo "<h3 style='color: #f59e0b; margin-top: 20px;'>💡 SOLUCIÓN:</h3>";
            echo "<p><strong>El orden de las columnas en tu Excel es DIFERENTE al que espera el código.</strong></p>";
            echo "<ol style='line-height: 2;'>";
            echo "<li>Usa <a href='verificar_excel.php' style='color: #667eea; font-weight: bold;'>verificar_excel.php</a> para ver el orden correcto</li>";
            echo "<li>Copia el código que te genera automáticamente</li>";
            echo "<li>Reemplázalo en procesar_excel.php</li>";
            echo "<li>Limpia la BD con TRUNCATE TABLE exportaciones;</li>";
            echo "<li>Carga el Excel de nuevo</li>";
            echo "</ol>";
        } else {
            echo "<p style='color: #10b981; font-weight: bold;'>✅ No se detectaron problemas obvios. El mapeo parece correcto.</p>";
        }
        
        echo "</div>";
        
        echo "<div style='margin-top: 30px; text-align: center;'>";
        echo "<a href='debug_datos.php' style='display: inline-block; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 8px; margin-right: 10px;'>← Analizar otro archivo</a>";
        echo "<a href='verificar_excel.php' style='display: inline-block; padding: 12px 24px; background: #10b981; color: white; text-decoration: none; border-radius: 8px;'>🔧 Ir a Verificar Excel</a>";
        echo "</div>";
        
        echo "</div></body></html>";
        
    } catch (Exception $e) {
        echo "<!DOCTYPE html><html><head><meta charset='UTF-8'></head><body>";
        echo "<div style='max-width: 800px; margin: 50px auto; padding: 30px; background: white; border-radius: 10px;'>";
        echo "<h2 style='color: #dc3545;'>❌ Error:</h2>";
        echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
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
    <title>Debug - Datos del Excel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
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
        h1 { color: #333; margin-bottom: 10px; font-size: 32px; }
        .subtitle { color: #666; margin-bottom: 30px; }
        .info-box {
            background: #fee2e2;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #ef4444;
            margin: 25px 0;
        }
        .info-box h3 { color: #dc2626; margin-bottom: 10px; }
        .upload-area {
            background: #fef2f2;
            padding: 40px;
            border: 3px dashed #ef4444;
            border-radius: 15px;
            text-align: center;
            margin: 30px 0;
        }
        input[type="file"] { display: none; }
        .file-label {
            display: inline-block;
            padding: 15px 40px;
            background: #ef4444;
            color: white;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .file-label:hover { background: #dc2626; }
        .file-name { margin-top: 15px; color: #666; min-height: 20px; }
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
        }
        button:disabled { background: #d1d5db; cursor: not-allowed; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Debug de Datos</h1>
        <p class="subtitle">Diagnóstico de problemas con fechas, peso y valor FOB</p>
        
        <div class="info-box">
            <h3>⚠️ ¿Por qué usar esto?</h3>
            <p>Esta herramienta te mostrará <strong>EXACTAMENTE</strong> qué datos está leyendo del Excel y cómo se están guardando en la base de datos. Te ayudará a identificar por qué los valores están mal.</p>
        </div>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="upload-area">
                <div style="font-size: 64px; margin-bottom: 20px;">🐛</div>
                <h3>Sube tu Excel para diagnosticar</h3>
                
                <input type="file" name="excel_file" id="excelFile" accept=".xlsx,.xls" required onchange="showFileName()">
                <label for="excelFile" class="file-label">📁 Seleccionar Archivo</label>
                <div class="file-name" id="fileName"></div>
            </div>
            
            <button type="submit" id="debugBtn" disabled>🔍 Diagnosticar Problema</button>
        </form>
    </div>
    
    <script>
        function showFileName() {
            const input = document.getElementById('excelFile');
            const fileNameDiv = document.getElementById('fileName');
            const btn = document.getElementById('debugBtn');
            
            if (input.files.length > 0) {
                fileNameDiv.textContent = '✅ ' + input.files[0].name;
                fileNameDiv.style.color = '#10b981';
                fileNameDiv.style.fontWeight = '600';
                btn.disabled = false;
            }
        }
    </script>
</body>
</html>