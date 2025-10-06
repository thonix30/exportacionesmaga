<?php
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
} catch (Exception $e) {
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
} catch (Exception $e) {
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
    
} catch (Exception $e) {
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
} catch (Exception $e) {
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
        // Procesar fecha
        $fecha = $row[2] ?? '';
        
        if (empty($fecha)) {
            throw new Exception("Fecha vacía");
        }
        
        // Convertir fecha de Excel a formato MySQL
        if (is_numeric($fecha)) {
            // Fecha en formato numérico de Excel
            $dateObj = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($fecha);
            $fechaFormateada = $dateObj->format('Y-m-d');
        } else {
            // Fecha en formato texto
            $fechaTemp = str_replace('/', '-', trim($fecha));
            $timestamp = strtotime($fechaTemp);
            
            if ($timestamp === false) {
                throw new Exception("Formato de fecha inválido: $fecha");
            }
            
            $fechaFormateada = date('Y-m-d', $timestamp);
        }
        
        // Validar que la fecha no sea 1970
        if ($fechaFormateada === '1970-01-01') {
            throw new Exception("Fecha inválida");
        }
        
        // Ejecutar inserción
        $resultado = $stmt->execute([
            trim($row[0] ?? ''),              // nombre_empresa
            trim($row[1] ?? ''),              // certificado
            $fechaFormateada,                 // fecha_emision
            trim($row[3] ?? ''),              // categoria_producto
            trim($row[4] ?? ''),              // pais_destino
            trim($row[5] ?? ''),              // producto
            floatval($row[6] ?? 0),           // peso_neto
            floatval($row[7] ?? 0),           // valor_fob
            trim($row[8] ?? ''),              // observaciones
            trim($row[9] ?? ''),              // destinatario
            trim($row[10] ?? ''),             // aduana
            trim($row[11] ?? '')              // emisor
        ]);
        
        if ($resultado) {
            $insertados++;
        }
        
    } catch (Exception $e) {
        $errores++;
        
        // Guardar solo los primeros 5 errores para no saturar la respuesta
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