<?php
// ========================================
// ARCHIVO DE DEPURACIÓN PARA VER QUÉ LEE DEL EXCEL
// ========================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

// Coloca aquí la ruta de tu archivo Excel
$archivoExcel = __DIR__ . '/Exportaciones  SIIA , Enero 1 - Julio 4 del 2025 (1).xlsx'; // ← CAMBIA ESTO

if (!file_exists($archivoExcel)) {
    die("❌ No se encuentra el archivo: $archivoExcel");
}

echo "<h2>🔍 DEPURACIÓN DE LECTURA DE EXCEL</h2>";
echo "<pre>";

try {
    $spreadsheet = IOFactory::load($archivoExcel);
    $worksheet = $spreadsheet->getActiveSheet();
    $rows = $worksheet->toArray();
    
    echo "✅ Archivo cargado correctamente\n";
    echo "📊 Total de filas: " . count($rows) . "\n\n";
    
    // Mostrar encabezados
    echo "════════════════════════════════════════\n";
    echo "ENCABEZADOS (Fila 1):\n";
    echo "════════════════════════════════════════\n";
    foreach ($rows[0] as $indice => $valor) {
        echo "Índice [$indice] = \"$valor\"\n";
    }
    
    echo "\n════════════════════════════════════════\n";
    echo "PRIMERAS 3 FILAS DE DATOS:\n";
    echo "════════════════════════════════════════\n\n";
    
    // Mostrar las primeras 3 filas de datos (índices 1, 2, 3)
    for ($i = 1; $i <= 3 && $i < count($rows); $i++) {
        $row = $rows[$i];
        
        echo "────────────────────────────────────────\n";
        echo "FILA #$i:\n";
        echo "────────────────────────────────────────\n";
        
        foreach ($row as $indice => $valor) {
            $tipo = gettype($valor);
            $valorMostrar = var_export($valor, true);
            echo "  [$indice] ($tipo) = $valorMostrar\n";
        }
        
        echo "\n📍 VALORES ESPECÍFICOS DE ESTA FILA:\n";
        echo "   • Empresa (índice 1): " . var_export($row[1] ?? null, true) . "\n";
        echo "   • Certificado (índice 2): " . var_export($row[2] ?? null, true) . "\n";
        echo "   • Fecha (índice 3): " . var_export($row[3] ?? null, true) . "\n";
        echo "   • Categoría (índice 4): " . var_export($row[4] ?? null, true) . "\n";
        echo "   • País (índice 5): " . var_export($row[5] ?? null, true) . "\n";
        echo "   • Producto (índice 6): " . var_export($row[6] ?? null, true) . "\n";
        echo "   • 🔴 PESO (índice 7): " . var_export($row[7] ?? null, true) . " → floatval = " . floatval($row[7] ?? 0) . "\n";
        echo "   • 🔴 VALOR FOB (índice 8): " . var_export($row[8] ?? null, true) . " → floatval = " . floatval($row[8] ?? 0) . "\n";
        echo "   • Observaciones (índice 9): " . var_export($row[9] ?? null, true) . "\n";
        echo "   • Destinatario (índice 10): " . var_export($row[10] ?? null, true) . "\n";
        echo "   • Aduana (índice 11): " . var_export($row[11] ?? null, true) . "\n";
        echo "   • Emisor (índice 12): " . var_export($row[12] ?? null, true) . "\n";
        echo "\n";
    }
    
    echo "════════════════════════════════════════\n";
    echo "✅ DEPURACIÓN COMPLETADA\n";
    echo "════════════════════════════════════════\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage();
}

echo "</pre>";
?>