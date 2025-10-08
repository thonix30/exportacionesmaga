<?php
// ========================================
// VERIFICAR AUTENTICACIÓN Y PERMISOS
// ========================================
require_once 'auth.php';
requiereAdministrador(); // Solo administradores pueden cargar archivos

// ========================================
// CONFIGURACIÓN PARA EVITAR ERRORES HTML
// ========================================
error_reporting(0);
ini_set('display_errors', 0);

// Limpiar todo el buffer de salida
while (ob_get_level()) {
    ob_end_clean();
}
ob_start();

// ========================================
// FUNCIÓN PARA ENVIAR RESPUESTA JSON
// ========================================
function enviarJSON($data) {
    // Limpiar buffer
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    // Asegurar que sea JSON
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// ========================================
// CAPTURAR ERRORES FATALES
// ========================================
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        enviarJSON([
            'success' => false,
            'message' => 'Error fatal del servidor',
            'error' => $error['message'],
            'archivo' => basename($error['file']),
            'linea' => $error['line']
        ]);
    }
});

// ========================================
// VALIDACIÓN INICIAL
// ========================================

// Verificar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    enviarJSON([
        'success' => false,
        'message' => 'Método no permitido. Usa POST.'
    ]);
}

// Verificar que se envió un archivo
if (!isset($_FILES['excel_file'])) {
    enviarJSON([
        'success' => false,
        'message' => 'No se recibió ningún archivo',
        'files' => array_keys($_FILES)
    ]);
}

$file = $_FILES['excel_file'];

// Verificar errores de carga
if ($file['error'] !== UPLOAD_ERR_OK) {
    $errores = [
        UPLOAD_ERR_INI_SIZE => 'El archivo es demasiado grande (excede upload_max_filesize)',
        UPLOAD_ERR_FORM_SIZE => 'El archivo es demasiado grande (excede MAX_FILE_SIZE)',
        UPLOAD_ERR_PARTIAL => 'El archivo se subió parcialmente',
        UPLOAD_ERR_NO_FILE => 'No se subió ningún archivo',
        UPLOAD_ERR_NO_TMP_DIR => 'Falta el directorio temporal',
        UPLOAD_ERR_CANT_WRITE => 'Error al escribir el archivo en el disco',
        UPLOAD_ERR_EXTENSION => 'Una extensión de PHP detuvo la subida'
    ];
    
    enviarJSON([
        'success' => false,
        'message' => $errores[$file['error']] ?? 'Error desconocido al subir el archivo',
        'error_code' => $file['error']
    ]);
}

// Validar extensión del archivo
$nombreArchivo = $file['name'];
$extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));

if (!in_array($extension, ['xls', 'xlsx'])) {
    enviarJSON([
        'success' => false,
        'message' => 'Solo se permiten archivos Excel (.xls o .xlsx)',
        'extension_recibida' => $extension
    ]);
}

// ========================================
// CARGAR DEPENDENCIAS
// ========================================

// Verificar config.php
if (!file_exists(__DIR__ . '/config.php')) {
    enviarJSON([
        'success' => false,
        'message' => 'No se encontró el archivo config.php',
        'directorio' => __DIR__
    ]);
}

try {
    require_once __DIR__ . '/config.php';
} catch (\Exception $e) {
    enviarJSON([
        'success' => false,
        'message' => 'Error al cargar config.php',
        'error' => $e->getMessage()
    ]);
}

// Verificar vendor/autoload.php
if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    enviarJSON([
        'success' => false,
        'message' => 'PhpSpreadsheet no está instalado',
        'solucion' => 'Ejecuta: composer install',
        'comando' => 'cd ' . __DIR__ . ' && composer install'
    ]);
}

try {
    require_once __DIR__ . '/vendor/autoload.php';
} catch (\Exception $e) {
    enviarJSON([
        'success' => false,
        'message' => 'Error al cargar vendor/autoload.php',
        'error' => $e->getMessage()
    ]);
}

// Verificar que la clase existe
if (!class_exists('PhpOffice\PhpSpreadsheet\IOFactory')) {
    enviarJSON([
        'success' => false,
        'message' => 'PhpSpreadsheet no está correctamente instalado',
        'solucion' => 'Ejecuta: composer require phpoffice/phpspreadsheet'
    ]);
}

use PhpOffice\PhpSpreadsheet\IOFactory;

// ========================================
// CONECTAR A LA BASE DE DATOS
// ========================================

try {
    $conn = getConnection();
} catch (Exception $e) {
    enviarJSON([
        'success' => false,
        'message' => 'No se puede conectar a la base de datos',
        'error' => $e->getMessage(),
        'solucion' => 'Verifica que MySQL esté iniciado y que la base de datos "exportaciones_db" exista'
    ]);
}

// Verificar que la tabla existe
try {
    $stmt = $conn->query("SELECT 1 FROM exportaciones LIMIT 1");
} catch (Exception $e) {
    enviarJSON([
        'success' => false,
        'message' => 'La tabla "exportaciones" no existe en la base de datos',
        'error' => $e->getMessage(),
        'solucion' => 'Ejecuta el script database.sql en phpMyAdmin'
    ]);
}

// ========================================
// PROCESAR EL ARCHIVO EXCEL
// ========================================

try {
    // Cargar el archivo
    $spreadsheet = IOFactory::load($file['tmp_name']);
    $worksheet = $spreadsheet->getActiveSheet();
    $rows = $worksheet->toArray();
    
} catch (\Exception $e) {
    enviarJSON([
        'success' => false,
        'message' => 'Error al leer el archivo Excel',
        'error' => $e->getMessage(),
        'archivo' => $nombreArchivo,
        'solucion' => 'Verifica que el archivo no esté corrupto y sea un Excel válido'
    ]);
}

// Verificar que hay datos
if (count($rows) < 2) {
    enviarJSON([
        'success' => false,
        'message' => 'El archivo está vacío o solo contiene encabezados',
        'filas_encontradas' => count($rows)
    ]);
}

// ========================================
// INSERTAR DATOS EN LA BASE DE DATOS
// ========================================

$insertados = 0;
$errores = 0;
$detallesErrores = [];

// Preparar la consulta SQL
$sql = "INSERT INTO exportaciones (
    nombre_empresa, certificado, fecha_emision, categoria_producto,
    pais_destino, producto, peso_neto, valor_fob,
    observaciones, destinatario, aduana, emisor
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

try {
    $stmt = $conn->prepare($sql);
} catch (\Exception $e) {
    enviarJSON([
        'success' => false,
        'message' => 'Error al preparar la consulta SQL',
        'error' => $e->getMessage()
    ]);
}

// Procesar cada fila (saltar la primera que son encabezados)
for ($i = 1; $i < count($rows); $i++) {
    $row = $rows[$i];
    
    // Saltar filas completamente vacías
    if (empty(array_filter($row))) {
        continue;
    }
    
    try {
        // ============================================
        // PASO 1: LEER LA FECHA DEL EXCEL
        // ============================================
        
        // La fecha está en la columna D (índice 3)
        $fecha = $row[3] ?? '';
        
        if (empty($fecha)) {
            throw new \Exception("Fecha vacía en la fila");
        }
        
        // ============================================
        // PASO 2: CONVERTIR FECHA A FORMATO MySQL (Y-m-d)
        // ============================================
        
        if (is_numeric($fecha)) {
            // Fecha en formato numérico de Excel (ej: 45678)
            $dateObj = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($fecha);
            $fechaFormateada = $dateObj->format('Y-m-d');
        } else {
            // Fecha en formato texto (ej: "04-07-2025" o "04/07/2025")
            $fechaTemp = str_replace('/', '-', trim(strval($fecha)));
            
            // Intentar parsear la fecha
            $timestamp = strtotime($fechaTemp);
            
            if ($timestamp === false) {
                // Si falla, intentar otro formato (DD-MM-YYYY a YYYY-MM-DD)
                $parts = explode('-', $fechaTemp);
                if (count($parts) === 3) {
                    // Formato DD-MM-YYYY
                    $fechaFormateada = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                } else {
                    throw new \Exception("Formato de fecha inválido: $fecha");
                }
            } else {
                $fechaFormateada = date('Y-m-d', $timestamp);
            }
        }
        
        // Validar que la fecha no sea inválida
        if ($fechaFormateada === '1970-01-01' || $fechaFormateada === '1969-12-31') {
            throw new \Exception("Fecha inválida: $fecha");
        }
        
        // ============================================
        // PASO 3: LIMPIAR VALORES NUMÉRICOS
        // ============================================
        
        // Eliminar comas de miles antes de convertir a float
        $pesoNeto = floatval(str_replace(',', '', trim($row[7] ?? '0')));
        $valorFob = floatval(str_replace(',', '', trim($row[8] ?? '0')));
        
        // ============================================
        // PASO 4: EJECUTAR INSERT CON ÍNDICES CORRECTOS
        // ============================================
        
        $resultado = $stmt->execute([
            trim($row[1] ?? ''),              // nombre_empresa (Columna B - índice 1)
            trim($row[2] ?? ''),              // certificado (Columna C - índice 2)
            $fechaFormateada,                 // fecha_emision (Columna D - índice 3)
            trim($row[4] ?? ''),              // categoria_producto (Columna E - índice 4)
            trim($row[5] ?? ''),              // pais_destino (Columna F - índice 5)
            trim($row[6] ?? ''),              // producto (Columna G - índice 6)
            $pesoNeto,                        // peso_neto (Columna H - índice 7) ✓ CORREGIDO
            $valorFob,                        // valor_fob (Columna I - índice 8) ✓ CORREGIDO
            trim($row[9] ?? ''),              // observaciones (Columna J - índice 9)
            trim($row[10] ?? ''),             // destinatario (Columna K - índice 10)
            trim($row[11] ?? ''),             // aduana (Columna L - índice 11)
            trim($row[12] ?? '')              // emisor (Columna M - índice 12)
        ]);
        
        if ($resultado) {
            $insertados++;
        }
        
    } catch (\Exception $e) {
        $errores++;
        if (count($detallesErrores) < 5) {
            $detallesErrores[] = "Fila " . ($i + 1) . ": " . $e->getMessage();
        }
    }
}

// ========================================
// ENVIAR RESPUESTA EXITOSA
// ========================================

$respuesta = [
    'success' => true,
    'message' => 'Procesamiento completado',
    'insertados' => $insertados,
    'errores' => $errores,
    'total_filas' => count($rows) - 1,
    'archivo' => $nombreArchivo
];

if ($errores > 0 && count($detallesErrores) > 0) {
    $respuesta['detalles_errores'] = $detallesErrores;
    $respuesta['nota'] = $errores > 5 ? "Se muestran solo los primeros 5 errores de $errores totales" : null;
}

enviarJSON($respuesta);
?>