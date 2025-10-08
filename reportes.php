<?php
require_once 'auth.php'; // Verificar autenticación
require_once 'config.php';

$conn = getConnection();

// ========================================
// FUNCIONES PARA ICONOS
// ========================================

// Función para obtener icono de producto
function getProductIcon($producto) {
    $producto = strtolower($producto);
    
    // Pescados y mariscos
    if (strpos($producto, 'atun') !== false || strpos($producto, 'pescado') !== false) return '🐟';
    if (strpos($producto, 'camaron') !== false || strpos($producto, 'camarón') !== false) return '🦐';
    if (strpos($producto, 'langosta') !== false) return '🦞';
    if (strpos($producto, 'tilapia') !== false) return '🐠';
    
    // Frutas
    if (strpos($producto, 'banano') !== false || strpos($producto, 'banana') !== false) return '🍌';
    if (strpos($producto, 'piña') !== false || strpos($producto, 'pina') !== false) return '🍍';
    if (strpos($producto, 'mango') !== false) return '🥭';
    if (strpos($producto, 'papaya') !== false) return '🍈';
    if (strpos($producto, 'aguacate') !== false) return '🥑';
    if (strpos($producto, 'melon') !== false || strpos($producto, 'melón') !== false) return '🍉';
    if (strpos($producto, 'fresa') !== false) return '🍓';
    
    // Vegetales
    if (strpos($producto, 'brocoli') !== false || strpos($producto, 'brócoli') !== false) return '🥦';
    if (strpos($producto, 'ejote') !== false) return '🫘';
    if (strpos($producto, 'tomate') !== false) return '🍅';
    if (strpos($producto, 'chile') !== false) return '🌶️';
    if (strpos($producto, 'lechuga') !== false) return '🥬';
    if (strpos($producto, 'zanahoria') !== false) return '🥕';
    
    // Otros productos
    if (strpos($producto, 'cafe') !== false || strpos($producto, 'café') !== false) return '☕';
    if (strpos($producto, 'azucar') !== false || strpos($producto, 'azúcar') !== false) return '🍬';
    if (strpos($producto, 'cardamomo') !== false) return '🌿';
    if (strpos($producto, 'carne') !== false) return '🥩';
    if (strpos($producto, 'pollo') !== false) return '🍗';
    if (strpos($producto, 'huevo') !== false) return '🥚';
    if (strpos($producto, 'leche') !== false || strpos($producto, 'lacteo') !== false) return '🥛';
    if (strpos($producto, 'queso') !== false) return '🧀';
    if (strpos($producto, 'miel') !== false) return '🍯';
    if (strpos($producto, 'flor') !== false) return '🌺';
    if (strpos($producto, 'maiz') !== false || strpos($producto, 'maíz') !== false) return '🌽';
    if (strpos($producto, 'frijol') !== false) return '🫘';
    
    // Icono genérico
    return '📦';
}

// Función para obtener bandera de país
function getCountryFlag($pais) {
    $pais = strtoupper(trim($pais));
    
    // Mapeo de países a banderas (emoji Unicode)
    $banderas = [
        'ESTADOS UNIDOS' => '🇺🇸',
        'USA' => '🇺🇸',
        'UNITED STATES' => '🇺🇸',
        'CANADA' => '🇨🇦',
        'CANADÁ' => '🇨🇦',
        'MEXICO' => '🇲🇽',
        'MÉXICO' => '🇲🇽',
        'ESPAÑA' => '🇪🇸',
        'SPAIN' => '🇪🇸',
        'ALEMANIA' => '🇩🇪',
        'GERMANY' => '🇩🇪',
        'FRANCIA' => '🇫🇷',
        'FRANCE' => '🇫🇷',
        'REINO UNIDO' => '🇬🇧',
        'UK' => '🇬🇧',
        'UNITED KINGDOM' => '🇬🇧',
        'ITALIA' => '🇮🇹',
        'ITALY' => '🇮🇹',
        'CHINA' => '🇨🇳',
        'JAPON' => '🇯🇵',
        'JAPÓN' => '🇯🇵',
        'JAPAN' => '🇯🇵',
        'COREA DEL SUR' => '🇰🇷',
        'SOUTH KOREA' => '🇰🇷',
        'BRASIL' => '🇧🇷',
        'BRAZIL' => '🇧🇷',
        'ARGENTINA' => '🇦🇷',
        'CHILE' => '🇨🇱',
        'COLOMBIA' => '🇨🇴',
        'PERU' => '🇵🇪',
        'PERÚ' => '🇵🇪',
        'VENEZUELA' => '🇻🇪',
        'ECUADOR' => '🇪🇨',
        'BOLIVIA' => '🇧🇴',
        'PARAGUAY' => '🇵🇾',
        'URUGUAY' => '🇺🇾',
        'COSTA RICA' => '🇨🇷',
        'PANAMA' => '🇵🇦',
        'PANAMÁ' => '🇵🇦',
        'NICARAGUA' => '🇳🇮',
        'HONDURAS' => '🇭🇳',
        'EL SALVADOR' => '🇸🇻',
        'GUATEMALA' => '🇬🇹',
        'BELICE' => '🇧🇿',
        'BELIZE' => '🇧🇿',
        'CUBA' => '🇨🇺',
        'REPUBLICA DOMINICANA' => '🇩🇴',
        'REPÚBLICA DOMINICANA' => '🇩🇴',
        'PUERTO RICO' => '🇵🇷',
        'JAMAICA' => '🇯🇲',
        'HAITI' => '🇭🇹',
        'HAITÍ' => '🇭🇹',
        'HOLANDA' => '🇳🇱',
        'NETHERLANDS' => '🇳🇱',
        'BELGICA' => '🇧🇪',
        'BÉLGICA' => '🇧🇪',
        'BELGIUM' => '🇧🇪',
        'SUIZA' => '🇨🇭',
        'SWITZERLAND' => '🇨🇭',
        'AUSTRIA' => '🇦🇹',
        'SUECIA' => '🇸🇪',
        'SWEDEN' => '🇸🇪',
        'NORUEGA' => '🇳🇴',
        'NORWAY' => '🇳🇴',
        'DINAMARCA' => '🇩🇰',
        'DENMARK' => '🇩🇰',
        'FINLANDIA' => '🇫🇮',
        'FINLAND' => '🇫🇮',
        'POLONIA' => '🇵🇱',
        'POLAND' => '🇵🇱',
        'RUSIA' => '🇷🇺',
        'RUSSIA' => '🇷🇺',
        'AUSTRALIA' => '🇦🇺',
        'NUEVA ZELANDA' => '🇳🇿',
        'NEW ZEALAND' => '🇳🇿',
        'INDIA' => '🇮🇳',
        'PAKISTAN' => '🇵🇰',
        'PAQUISTÁN' => '🇵🇰',
        'BANGLADESH' => '🇧🇩',
        'TAILANDIA' => '🇹🇭',
        'THAILAND' => '🇹🇭',
        'VIETNAM' => '🇻🇳',
        'FILIPINAS' => '🇵🇭',
        'PHILIPPINES' => '🇵🇭',
        'INDONESIA' => '🇮🇩',
        'MALASIA' => '🇲🇾',
        'MALAYSIA' => '🇲🇾',
        'SINGAPUR' => '🇸🇬',
        'SINGAPORE' => '🇸🇬',
        'TAIWAN' => '🇹🇼',
        'HONG KONG' => '🇭🇰',
        'ISRAEL' => '🇮🇱',
        'TURQUIA' => '🇹🇷',
        'TURQUÍA' => '🇹🇷',
        'TURKEY' => '🇹🇷',
        'EGIPTO' => '🇪🇬',
        'EGYPT' => '🇪🇬',
        'SUDAFRICA' => '🇿🇦',
        'SUDÁFRICA' => '🇿🇦',
        'SOUTH AFRICA' => '🇿🇦',
        'MARRUECOS' => '🇲🇦',
        'MOROCCO' => '🇲🇦',
        'KENIA' => '🇰🇪',
        'KENYA' => '🇰🇪',
        'NIGERIA' => '🇳🇬',
        'ETIOPIA' => '🇪🇹',
        'ETIOPÍA' => '🇪🇹',
        'ETHIOPIA' => '🇪🇹'
    ];
    
    return $banderas[$pais] ?? '🌍';
}

// Función para obtener icono de categoría
function getCategoryIcon($categoria) {
    $categoria = strtoupper(trim($categoria));
    
    $iconos = [
        'HIDROBIOLOGICOS' => '🐟',
        'HIDROBIOLÓGICOS' => '🐟',
        'ACUICULTURA' => '🐠',
        'FRUTAS' => '🍎',
        'VEGETALES' => '🥬',
        'HORTALIZAS' => '🥕',
        'CAFE' => '☕',
        'CAFÉ' => '☕',
        'AZUCAR' => '🍬',
        'AZÚCAR' => '🍬',
        'CARNE' => '🥩',
        'LACTEOS' => '🥛',
        'LÁCTEOS' => '🥛',
        'GRANOS' => '🌾',
        'CEREALES' => '🌾',
        'FLORES' => '🌺',
        'PLANTAS' => '🌿',
        'ESPECIAS' => '🌶️',
        'APICOLA' => '🍯',
        'APÍCOLA' => '🍯',
        'TEXTILES' => '🧵',
        'MADERA' => '🪵',
        'ARTESANIAS' => '🎨',
        'ARTESANÍAS' => '🎨'
    ];
    
    return $iconos[$categoria] ?? '📦';
}

// ========================================
// OBTENER FECHAS DEL FILTRO
// ========================================
$fechaDesde = isset($_GET['fecha_desde']) ? $_GET['fecha_desde'] : '';
$fechaHasta = isset($_GET['fecha_hasta']) ? $_GET['fecha_hasta'] : '';

// Si no hay fechas, usar últimos 12 meses por defecto
if (empty($fechaDesde)) {
    $fechaDesde = date('Y-m-d', strtotime('-12 months'));
}
if (empty($fechaHasta)) {
    $fechaHasta = date('Y-m-d');
}

// Construir cláusula WHERE para filtros de fecha
$whereClause = "WHERE fecha_emision BETWEEN ? AND ?";
$params = [$fechaDesde, $fechaHasta];

// ========================================
// OBTENER DATOS PARA REPORTES
// ========================================

// 1. Exportaciones por mes
$exportacionesPorMes = [];
try {
    $stmt = $conn->prepare("
        SELECT 
            DATE_FORMAT(fecha_emision, '%Y-%m') as mes,
            COUNT(*) as cantidad,
            SUM(valor_fob) as total_fob,
            SUM(peso_neto) as total_peso
        FROM exportaciones
        $whereClause
        GROUP BY mes
        ORDER BY mes ASC
    ");
    $stmt->execute($params);
    $exportacionesPorMes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\Exception $e) {
    // Error silencioso
}

// 2. Top 10 Productos más exportados
$topProductos = [];
try {
    $stmt = $conn->prepare("
        SELECT 
            producto,
            COUNT(*) as cantidad,
            SUM(valor_fob) as total_fob,
            SUM(peso_neto) as total_peso
        FROM exportaciones
        $whereClause
        AND producto IS NOT NULL AND producto != ''
        GROUP BY producto
        ORDER BY total_fob DESC
        LIMIT 10
    ");
    $stmt->execute($params);
    $topProductos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\Exception $e) {
    // Error silencioso
}

// 3. Top 10 Países destino
$topPaises = [];
try {
    $stmt = $conn->prepare("
        SELECT 
            pais_destino,
            COUNT(*) as cantidad,
            SUM(valor_fob) as total_fob,
            SUM(peso_neto) as total_peso
        FROM exportaciones
        $whereClause
        AND pais_destino IS NOT NULL AND pais_destino != ''
        GROUP BY pais_destino
        ORDER BY total_fob DESC
        LIMIT 10
    ");
    $stmt->execute($params);
    $topPaises = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\Exception $e) {
    // Error silencioso
}

// 4. Top Categorías
$topCategorias = [];
try {
    $stmt = $conn->prepare("
        SELECT 
            categoria_producto,
            COUNT(*) as cantidad,
            SUM(valor_fob) as total_fob,
            SUM(peso_neto) as total_peso
        FROM exportaciones
        $whereClause
        AND categoria_producto IS NOT NULL AND categoria_producto != ''
        GROUP BY categoria_producto
        ORDER BY total_fob DESC
        LIMIT 10
    ");
    $stmt->execute($params);
    $topCategorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\Exception $e) {
    // Error silencioso
}

// 5. Top Empresas exportadoras
$topEmpresas = [];
try {
    $stmt = $conn->prepare("
        SELECT 
            nombre_empresa,
            COUNT(*) as cantidad,
            SUM(valor_fob) as total_fob,
            SUM(peso_neto) as total_peso
        FROM exportaciones
        $whereClause
        AND nombre_empresa IS NOT NULL AND nombre_empresa != ''
        GROUP BY nombre_empresa
        ORDER BY total_fob DESC
        LIMIT 10
    ");
    $stmt->execute($params);
    $topEmpresas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\Exception $e) {
    // Error silencioso
}

// 6. Estadísticas generales
$statsGenerales = [
    'total_exportaciones' => 0,
    'valor_total' => 0,
    'peso_total' => 0,
    'promedio_fob' => 0
];
try {
    $stmt = $conn->prepare("
        SELECT 
            COUNT(*) as total,
            SUM(valor_fob) as valor_total,
            SUM(peso_neto) as peso_total,
            AVG(valor_fob) as promedio_fob
        FROM exportaciones
        $whereClause
    ");
    $stmt->execute($params);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $statsGenerales = [
        'total_exportaciones' => $result['total'],
        'valor_total' => $result['valor_total'] ?? 0,
        'peso_total' => $result['peso_total'] ?? 0,
        'promedio_fob' => $result['promedio_fob'] ?? 0
    ];
} catch (\Exception $e) {
    // Error silencioso
}

// Formatear fechas para mostrar
$fechaDesdeFormato = date('d/m/Y', strtotime($fechaDesde));
$fechaHastaFormato = date('d/m/Y', strtotime($fechaHasta));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes de Exportaciones - MAGA</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chart-container {
            position: relative;
            height: 400px;
            margin-bottom: 40px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }
        
        .report-section {
            margin-bottom: 40px;
        }
        
        .report-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .report-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .report-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }
        
        .report-card h3 {
            font-size: 14px;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        
        .report-card .value {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .report-card .description {
            font-size: 13px;
            color: var(--text-light);
        }
        
        .ranking-table {
            width: 100%;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }
        
        .ranking-table table {
            width: 100%;
            min-width: auto;
        }
        
        .ranking-table th {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            padding: 15px;
            text-align: left;
            color: white;
            font-size: 12px;
            text-transform: uppercase;
        }
        
        .ranking-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
        }
        
        .ranking-table tr:hover {
            background: var(--light);
        }
        
        .rank-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-weight: 700;
            font-size: 14px;
        }
        
        .rank-1 {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
        }
        
        .rank-2 {
            background: linear-gradient(135deg, #d1d5db 0%, #9ca3af 100%);
            color: white;
        }
        
        .rank-3 {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white;
        }
        
        .rank-other {
            background: var(--light);
            color: var(--text);
        }
        
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            background: var(--success);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-print:hover {
            background: var(--success-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.3);
        }
        
        /* Filtros de Fecha */
        .filter-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            margin-bottom: 30px;
        }
        
        .filter-form {
            display: flex;
            gap: 15px;
            align-items: flex-end;
            flex-wrap: wrap;
        }
        
        .filter-group {
            flex: 1;
            min-width: 200px;
        }
        
        .filter-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .filter-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            color: var(--text);
            background: white;
            transition: all 0.3s ease;
        }
        
        .filter-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        
        .btn-filter {
            padding: 12px 30px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        
        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-reset {
            padding: 12px 30px;
            background: var(--danger);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        
        .btn-reset:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(239, 68, 68, 0.4);
        }
        
        .period-badge {
            display: inline-block;
            padding: 8px 16px;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 2px solid var(--info);
            border-radius: 10px;
            color: var(--info);
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }
        
        .no-data svg {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
        }
        
        /* Grid para tablas lado a lado */
        .tables-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .table-column {
            width: 100%;
        }
        
        .table-column .report-title {
            font-size: 20px;
            margin-bottom: 15px;
        }
        
        .table-column .ranking-table table {
            font-size: 13px;
        }
        
        .table-column .ranking-table th {
            padding: 12px 10px;
            font-size: 11px;
        }
        
        .table-column .ranking-table td {
            padding: 12px 10px;
            font-size: 13px;
        }
        
        .table-column .rank-badge {
            width: 26px;
            height: 26px;
            font-size: 12px;
        }
        
        /* Iconos de productos y banderas */
        .product-icon,
        .country-flag {
            font-size: 20px;
            margin-right: 8px;
            display: inline-block;
            vertical-align: middle;
        }
        
        .product-icon {
            animation: bounce-icon 2s ease-in-out infinite;
        }
        
        .country-flag {
            animation: wave-flag 3s ease-in-out infinite;
        }
        
        @keyframes bounce-icon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-3px); }
        }
        
        @keyframes wave-flag {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-5deg); }
            75% { transform: rotate(5deg); }
        }
        
        @media print {
            .btn-back, .btn-print, .btn-filter, .btn-reset, 
            .header-badge, .filter-section { display: none; }
            .chart-container { page-break-inside: avoid; }
            body { background: white; }
            .background-gradient { display: none; }
            .product-icon, .country-flag { animation: none; }
        }
        
        @media (max-width: 768px) {
            .filter-form {
                flex-direction: column;
            }
            
            .filter-group {
                width: 100%;
            }
            
            .btn-filter, .btn-reset {
                width: 100%;
            }
            
            .chart-container {
                height: 300px;
                padding: 20px;
            }
            
            .tables-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .table-column .report-title {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="background-gradient"></div>
    
    <div class="container">
        <header class="header-modern">
            <div class="header-content">
                <div class="header-icon">📊</div>
                <div>
                    <h1 class="header-title">Reportes de Exportaciones</h1>
                    <p class="header-subtitle">Análisis y estadísticas detalladas - MAGA</p>
                </div>
            </div>
            <div class="header-badge">
                <span class="badge-pulse"></span>
                <?php echo getNombreUsuario(); ?>
            </div>
        </header>
        
        <div style="margin-bottom: 30px;">
            <a href="index.php" class="btn-back">
                ← Volver al inicio
            </a>
            <button onclick="window.print()" class="btn-print">
                🖨️ Imprimir Reporte
            </button>
        </div>
        
        <!-- Filtros de Fecha -->
        <div class="filter-section">
            <h3 style="margin-bottom: 20px; color: var(--dark); font-size: 18px;">
                🔍 Filtrar Reporte por Fechas
            </h3>
            <form method="GET" action="reportes.php" class="filter-form">
                <div class="filter-group">
                    <label>📅 Fecha Desde</label>
                    <input type="date" name="fecha_desde" value="<?php echo $fechaDesde; ?>" required>
                </div>
                <div class="filter-group">
                    <label>📅 Fecha Hasta</label>
                    <input type="date" name="fecha_hasta" value="<?php echo $fechaHasta; ?>" required>
                </div>
                <div>
                    <button type="submit" class="btn-filter">
                        📊 Generar Reporte
                    </button>
                </div>
                <div>
                    <button type="button" class="btn-reset" onclick="window.location.href='reportes.php'">
                        🔄 Restablecer
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Indicador del Periodo -->
        <div class="period-badge">
            📆 Periodo: <?php echo $fechaDesdeFormato; ?> - <?php echo $fechaHastaFormato; ?>
        </div>
        
        <?php if ($statsGenerales['total_exportaciones'] > 0): ?>
        
        <!-- Estadísticas Generales -->
        <div class="report-section">
            <h2 class="report-title">📈 Resumen del Periodo</h2>
            <div class="report-grid">
                <div class="report-card">
                    <h3>Total Exportaciones</h3>
                    <div class="value"><?php echo number_format($statsGenerales['total_exportaciones']); ?></div>
                    <div class="description">Registros en el periodo</div>
                </div>
                <div class="report-card">
                    <h3>Valor FOB Total</h3>
                    <div class="value">$<?php echo number_format($statsGenerales['valor_total'], 2); ?></div>
                    <div class="description">Dólares estadounidenses</div>
                </div>
                <div class="report-card">
                    <h3>Peso Total</h3>
                    <div class="value"><?php echo number_format($statsGenerales['peso_total'], 2); ?> kg</div>
                    <div class="description">Kilogramos exportados</div>
                </div>
                <div class="report-card">
                    <h3>Promedio FOB</h3>
                    <div class="value">$<?php echo number_format($statsGenerales['promedio_fob'], 2); ?></div>
                    <div class="description">Por exportación</div>
                </div>
            </div>
        </div>
        
        <div class="main-content">
            <!-- Gráfico: Exportaciones por Mes -->
            <?php if (!empty($exportacionesPorMes)): ?>
            <div class="report-section">
                <h2 class="report-title">📅 Exportaciones por Mes</h2>
                <div class="chart-container">
                    <canvas id="chartMeses"></canvas>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Tablas lado a lado: Productos y Países -->
            <?php if (!empty($topProductos) || !empty($topPaises)): ?>
            <div class="report-section">
                <div class="tables-grid">
                    <!-- Top 10 Productos -->
                    <?php if (!empty($topProductos)): ?>
                    <div class="table-column">
                        <h2 class="report-title">🏆 Top 10 Productos</h2>
                        <div class="ranking-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>Producto</th>
                                        <th>Cant.</th>
                                        <th>Valor FOB</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($topProductos as $index => $producto): ?>
                                    <tr>
                                        <td>
                                            <span class="rank-badge <?php 
                                                echo $index === 0 ? 'rank-1' : 
                                                    ($index === 1 ? 'rank-2' : 
                                                    ($index === 2 ? 'rank-3' : 'rank-other')); 
                                            ?>">
                                                <?php echo $index + 1; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($index < 3): ?>
                                                <span class="product-icon"><?php echo getProductIcon($producto['producto']); ?></span>
                                            <?php endif; ?>
                                            <strong><?php echo htmlspecialchars($producto['producto']); ?></strong>
                                        </td>
                                        <td><?php echo number_format($producto['cantidad']); ?></td>
                                        <td>$<?php echo number_format($producto['total_fob'], 2); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Top 10 Países -->
                    <?php if (!empty($topPaises)): ?>
                    <div class="table-column">
                        <h2 class="report-title">🌍 Top 10 Países</h2>
                        <div class="ranking-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>País</th>
                                        <th>Cant.</th>
                                        <th>Valor FOB</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($topPaises as $index => $pais): ?>
                                    <tr>
                                        <td>
                                            <span class="rank-badge <?php 
                                                echo $index === 0 ? 'rank-1' : 
                                                    ($index === 1 ? 'rank-2' : 
                                                    ($index === 2 ? 'rank-3' : 'rank-other')); 
                                            ?>">
                                                <?php echo $index + 1; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($index < 3): ?>
                                                <span class="country-flag"><?php echo getCountryFlag($pais['pais_destino']); ?></span>
                                            <?php endif; ?>
                                            <strong><?php echo htmlspecialchars($pais['pais_destino']); ?></strong>
                                        </td>
                                        <td><?php echo number_format($pais['cantidad']); ?></td>
                                        <td>$<?php echo number_format($pais['total_fob'], 2); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Gráfico: Top Países (debajo de las tablas) -->
            <?php if (!empty($topPaises)): ?>
            <div class="report-section">
                <h2 class="report-title">📊 Gráfico de Países de Destino</h2>
                <div class="chart-container">
                    <canvas id="chartPaises"></canvas>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Gráfico: Categorías -->
            <?php if (!empty($topCategorias)): ?>
            <div class="report-section">
                <h2 class="report-title">📦 Categorías Más Exportadas</h2>
                <div class="chart-container">
                    <canvas id="chartCategorias"></canvas>
                </div>
                <div class="ranking-table" style="margin-top: 20px;">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Categoría</th>
                                <th>Exportaciones</th>
                                <th>Valor FOB</th>
                                <th>Peso Total (kg)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topCategorias as $index => $categoria): ?>
                            <tr>
                                <td>
                                    <span class="rank-badge <?php 
                                        echo $index === 0 ? 'rank-1' : 
                                            ($index === 1 ? 'rank-2' : 
                                            ($index === 2 ? 'rank-3' : 'rank-other')); 
                                    ?>">
                                        <?php echo $index + 1; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($index < 3): ?>
                                        <span class="product-icon"><?php echo getCategoryIcon($categoria['categoria_producto']); ?></span>
                                    <?php endif; ?>
                                    <strong><?php echo htmlspecialchars($categoria['categoria_producto']); ?></strong>
                                </td>
                                <td><?php echo number_format($categoria['cantidad']); ?></td>
                                <td>$<?php echo number_format($categoria['total_fob'], 2); ?></td>
                                <td><?php echo number_format($categoria['total_peso'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Top 10 Empresas -->
            <?php if (!empty($topEmpresas)): ?>
            <div class="report-section">
                <h2 class="report-title">🏢 Top 10 Empresas Exportadoras</h2>
                <div class="ranking-table">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Empresa</th>
                                <th>Exportaciones</th>
                                <th>Valor FOB</th>
                                <th>Peso Total (kg)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topEmpresas as $index => $empresa): ?>
                            <tr>
                                <td>
                                    <span class="rank-badge <?php 
                                        echo $index === 0 ? 'rank-1' : 
                                            ($index === 1 ? 'rank-2' : 
                                            ($index === 2 ? 'rank-3' : 'rank-other')); 
                                    ?>">
                                        <?php echo $index + 1; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($index < 3): ?>
                                        <span class="product-icon">🏢</span>
                                    <?php endif; ?>
                                    <strong><?php echo htmlspecialchars($empresa['nombre_empresa']); ?></strong>
                                </td>
                                <td><?php echo number_format($empresa['cantidad']); ?></td>
                                <td>$<?php echo number_format($empresa['total_fob'], 2); ?></td>
                                <td><?php echo number_format($empresa['total_peso'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <?php else: ?>
        <!-- No hay datos -->
        <div class="main-content">
            <div class="no-data">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z" stroke="currentColor" stroke-width="2"/>
                </svg>
                <h3>No hay datos para el periodo seleccionado</h3>
                <p>Intenta seleccionar un rango de fechas diferente</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <footer class="footer-modern">
        <p>© 2025 MAGA - Ministerio de Agricultura, Ganadería y Alimentación</p>
        <p>Reporte generado el <?php echo date('d/m/Y H:i:s'); ?></p>
    </footer>
    
    <script>
        // Configuración global de Chart.js
        Chart.defaults.font.family = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
        Chart.defaults.font.size = 12;
        
        // Gráfico: Exportaciones por Mes
        <?php if (!empty($exportacionesPorMes)): ?>
        const ctxMeses = document.getElementById('chartMeses').getContext('2d');
        new Chart(ctxMeses, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($exportacionesPorMes, 'mes')); ?>,
                datasets: [{
                    label: 'Valor FOB ($)',
                    data: <?php echo json_encode(array_column($exportacionesPorMes, 'total_fob')); ?>,
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Cantidad de Exportaciones',
                    data: <?php echo json_encode(array_column($exportacionesPorMes, 'cantidad')); ?>,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Valor FOB ($)'
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Cantidad'
                        },
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    title: {
                        display: true,
                        text: 'Evolución de Exportaciones en el Periodo'
                    }
                }
            }
        });
        <?php endif; ?>
        
        // Gráfico: Top Países
        <?php if (!empty($topPaises)): ?>
        const ctxPaises = document.getElementById('chartPaises').getContext('2d');
        new Chart(ctxPaises, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($topPaises, 'pais_destino')); ?>,
                datasets: [{
                    label: 'Valor FOB ($)',
                    data: <?php echo json_encode(array_column($topPaises, 'total_fob')); ?>,
                    backgroundColor: [
                        'rgba(102, 126, 234, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(236, 72, 153, 0.8)',
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(251, 146, 60, 0.8)',
                        'rgba(168, 85, 247, 0.8)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Valor FOB por País de Destino'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Valor FOB ($)'
                        }
                    }
                }
            }
        });
        <?php endif; ?>
        
        // Gráfico: Categorías (Pie Chart)
        <?php if (!empty($topCategorias)): ?>
        const ctxCategorias = document.getElementById('chartCategorias').getContext('2d');
        new Chart(ctxCategorias, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_column($topCategorias, 'categoria_producto')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($topCategorias, 'total_fob')); ?>,
                    backgroundColor: [
                        '#667eea',
                        '#10b981',
                        '#f59e0b',
                        '#ef4444',
                        '#3b82f6',
                        '#8b5cf6',
                        '#ec4899',
                        '#22c55e',
                        '#fb923c',
                        '#a855f7'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    },
                    title: {
                        display: true,
                        text: 'Distribución de Valor FOB por Categoría'
                    }
                }
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>