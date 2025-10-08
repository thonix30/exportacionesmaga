<?php
// verificar_columnas.php
// Script para verificar el mapeo correcto de columnas del Excel

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Verificar que se envió un archivo
if (!isset($_FILES['excel_file'])) {
    die("Por favor sube un archivo Excel");
}

require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

try {
    // Cargar el archivo Excel
    $spreadsheet = IOFactory::load($_FILES['excel_file']['tmp_name']);
    $worksheet = $spreadsheet->getActiveSheet();
    $rows = $worksheet->toArray();
    
    echo "<h2>Verificación de Columnas del Excel</h2>";
    echo "<p>Total de filas: " . count($rows) . "</p>";
    
    // Mostrar encabezados (primera fila)
    echo "<h3>Encabezados detectados:</h3>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Índice PHP</th><th>Columna Excel</th><th>Valor del Encabezado</th></tr>";
    
    $columnas = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O'];
    
    if (isset($rows[0])) {
        foreach ($rows[0] as $index => $header) {
            echo "<tr>";
            echo "<td>$index</td>";
            echo "<td>" . ($columnas[$index] ?? 'Col ' . $index) . "</td>";
            echo "<td>" . htmlspecialchars($header ?? 'VACÍO') . "</td>";
            echo "</tr>";
        }
    }
    echo "</table>";
    
    // Mostrar las primeras 3 filas de datos
    echo "<h3>Primeras 3 filas de datos:</h3>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    
    // Encabezados de la tabla
    echo "<tr>";
    echo "<th>Fila</th>";
    for ($i = 0; $i < min(13, count($rows[0])); $i++) {
        echo "<th>Índice $i<br/>Col " . ($columnas[$i] ?? $i) . "</th>";
    }
    echo "</tr>";
    
    // Mostrar datos
    for ($r = 1; $r <= min(3, count($rows) - 1); $r++) {
        echo "<tr>";
        echo "<td><strong>Fila " . ($r + 1) . "</strong></td>";
        
        for ($c = 0; $c < min(13, count($rows[$r])); $c++) {
            $valor = $rows[$r][$c] ?? '';
            
            // Si es la columna de fecha (índice 2), mostrar información adicional
            if ($c == 2) {
                if (is_numeric($valor)) {
                    $dateObj = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);
                    $fechaFormateada = $dateObj->format('Y-m-d');
                    echo "<td>$valor<br/><small>(→ $fechaFormateada)</small></td>";
                } else {
                    echo "<td>" . htmlspecialchars($valor) . "</td>";
                }
            } else {
                echo "<td>" . htmlspecialchars(substr($valor, 0, 50)) . "</td>";
            }
        }
        echo "</tr>";
    }
    echo "</table>";
    
    // Mapeo esperado
    echo "<h3>Mapeo esperado según tu base de datos:</h3>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Campo BD</th><th>Índice PHP</th><th>Columna Excel</th><th>Valor en Fila 2</th></tr>";
    
    $mapeo = [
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
    
    foreach ($mapeo as $campo => $indice) {
        echo "<tr>";
        echo "<td><strong>$campo</strong></td>";
        echo "<td>$indice</td>";
        echo "<td>" . ($columnas[$indice] ?? 'Col ' . $indice) . "</td>";
        echo "<td>";
        if (isset($rows[1][$indice])) {
            $valor = $rows[1][$indice];
            if ($campo == 'peso_neto' || $campo == 'valor_fob') {
                echo "<span style='color: red; font-weight: bold;'>" . htmlspecialchars($valor) . "</span>";
            } else {
                echo htmlspecialchars(substr($valor, 0, 50));
            }
        } else {
            echo "NO EXISTE";
        }
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<div style='background: yellow; padding: 10px; margin-top: 20px;'>";
    echo "<h3>⚠️ IMPORTANTE - Verifica que:</h3>";
    echo "<ul>";
    echo "<li><strong>peso_neto</strong> está en el índice 6 (Columna G) - Valor actual: " . ($rows[1][6] ?? 'VACÍO') . "</li>";
    echo "<li><strong>valor_fob</strong> está en el índice 7 (Columna H) - Valor actual: " . ($rows[1][7] ?? 'VACÍO') . "</li>";
    echo "</ul>";
    echo "<p>Si estos valores no coinciden con lo esperado, ajusta los índices en procesar_excel.php</p>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verificar Columnas Excel</title>
    <meta charset="UTF-8">
</head>
<body>
    <?php if ($_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
    <h2>Subir Excel para Verificar</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="excel_file" accept=".xls,.xlsx" required>
        <button type="submit">Verificar Columnas</button>
    </form>
    <?php endif; ?>
</body>
</html>