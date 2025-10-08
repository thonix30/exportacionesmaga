<?php
require_once 'config.php';

header('Content-Type: application/json');

try {
    $conn = getConnection();
    
    // Si se solicitan los filtros
    if (isset($_GET['get_filters'])) {
        // Obtener países únicos
        $stmt = $conn->query("SELECT DISTINCT pais_destino FROM exportaciones ORDER BY pais_destino");
        $paises = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        // Obtener categorías únicas
        $stmt = $conn->query("SELECT DISTINCT categoria_producto FROM exportaciones ORDER BY categoria_producto");
        $categorias = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        // Obtener emisores únicos
        $stmt = $conn->query("SELECT DISTINCT emisor FROM exportaciones WHERE emisor IS NOT NULL AND emisor != '' ORDER BY emisor");
        $emisores = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo json_encode([
            'success' => true,
            'paises' => $paises,
            'categorias' => $categorias,
            'emisores' => $emisores
        ]);
        exit;
    }
    
    // Parámetros de paginación
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $perPage = 20;
    $offset = ($page - 1) * $perPage;
    
    // Parámetros de filtrado
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $filtroPais = isset($_GET['pais']) ? trim($_GET['pais']) : '';
    $filtroCategoria = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';
    $filtroEmisor = isset($_GET['emisor']) ? trim($_GET['emisor']) : '';
    $fechaDesde = isset($_GET['fechaDesde']) ? trim($_GET['fechaDesde']) : '';
    $fechaHasta = isset($_GET['fechaHasta']) ? trim($_GET['fechaHasta']) : '';
    
    // Construir consulta SQL
    $whereConditions = [];
    $params = [];
    
    // Búsqueda general
    if (!empty($search)) {
        $whereConditions[] = "(
            nombre_empresa LIKE ? OR 
            pais_destino LIKE ? OR 
            producto LIKE ? OR 
            certificado LIKE ? OR
            categoria_producto LIKE ? OR
            destinatario LIKE ? OR
            aduana LIKE ? OR
            emisor LIKE ?
        )";
        $searchParam = "%{$search}%";
        $params = array_fill(0, 8, $searchParam);
    }
    
    // Filtro de país
    if (!empty($filtroPais)) {
        $whereConditions[] = "pais_destino = ?";
        $params[] = $filtroPais;
    }
    
    // Filtro de categoría
    if (!empty($filtroCategoria)) {
        $whereConditions[] = "categoria_producto = ?";
        $params[] = $filtroCategoria;
    }
    
    // Filtro de emisor
    if (!empty($filtroEmisor)) {
        $whereConditions[] = "emisor = ?";
        $params[] = $filtroEmisor;
    }
    
    // Filtro de fecha desde
    if (!empty($fechaDesde)) {
        $whereConditions[] = "fecha_emision >= ?";
        $params[] = $fechaDesde;
    }
    
    // Filtro de fecha hasta
    if (!empty($fechaHasta)) {
        $whereConditions[] = "fecha_emision <= ?";
        $params[] = $fechaHasta;
    }
    
    $whereClause = '';
    if (count($whereConditions) > 0) {
        $whereClause = " WHERE " . implode(" AND ", $whereConditions);
    }
    
    // Contar total de registros
    $countSql = "SELECT COUNT(*) as total FROM exportaciones" . $whereClause;
    $countStmt = $conn->prepare($countSql);
    $countStmt->execute($params);
    $totalRecords = $countStmt->fetch()['total'];
    $totalPages = ceil($totalRecords / $perPage);
    
    // Obtener registros con TODOS los campos
    $sql = "SELECT 
        id,
        nombre_empresa,
        certificado,
        fecha_emision,
        categoria_producto,
        pais_destino,
        producto,
        peso_neto,
        valor_fob,
        observaciones,
        destinatario,
        aduana,
        emisor,
        fecha_registro
    FROM exportaciones" . $whereClause . " ORDER BY fecha_emision DESC LIMIT ? OFFSET ?";
    
    $stmt = $conn->prepare($sql);
    
    // Agregar límite y offset a los parámetros
    $params[] = $perPage;
    $params[] = $offset;
    
    $stmt->execute($params);
    $records = $stmt->fetchAll();
    
    // Formatear fechas y valores
    foreach ($records as &$record) {
        $record['fecha_emision'] = date('d/m/Y', strtotime($record['fecha_emision']));
        $record['peso_neto'] = number_format($record['peso_neto'], 2, '.', '');
        $record['valor_fob'] = number_format($record['valor_fob'], 2, '.', '');
    }
    
    echo json_encode([
        'success' => true,
        'records' => $records,
        'total_records' => $totalRecords,
        'current_page' => $page,
        'total_pages' => $totalPages,
        'per_page' => $perPage
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener datos: ' . $e->getMessage()
    ]);
}
?>