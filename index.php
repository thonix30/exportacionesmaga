<?php
require_once 'config.php';

// Obtener estadísticas
$conn = getConnection();

$stats = [
    'total_registros' => 0,
    'total_valor_fob' => 0,
    'total_peso' => 0,
    'total_empresas' => 0
];

try {
    $stmt = $conn->query("SELECT 
        COUNT(*) as total,
        SUM(valor_fob) as total_fob,
        SUM(peso_neto) as total_peso,
        COUNT(DISTINCT nombre_empresa) as empresas
    FROM exportaciones");
    
    $result = $stmt->fetch();
    $stats = [
        'total_registros' => $result['total'],
        'total_valor_fob' => $result['total_fob'] ?? 0,
        'total_peso' => $result['total_peso'] ?? 0,
        'total_empresas' => $result['empresas']
    ];
} catch (Exception $e) {
    // Continuar con valores por defecto
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Exportaciones</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Estilos adicionales para la tabla completa */
        .table-wrapper {
            overflow-x: auto;
            margin-top: 20px;
        }
        
        table {
            min-width: 1400px;
        }
        
        .btn-detalle {
            padding: 6px 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .btn-detalle:hover {
            background: #5568d3;
        }
        
        .modal-detalle {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-detalle.active {
            display: flex;
        }
        
        .modal-detalle-content {
            background: white;
            padding: 40px;
            border-radius: 15px;
            max-width: 700px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .detalle-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 15px;
            margin-top: 20px;
        }
        
        .detalle-label {
            font-weight: bold;
            color: #666;
        }
        
        .detalle-value {
            color: #333;
        }
        
        .filtros {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .filtro-item {
            flex: 1;
            min-width: 200px;
        }
        
        .filtro-item label {
            display: block;
            margin-bottom: 5px;
            font-size: 13px;
            font-weight: 600;
            color: #666;
        }
        
        .filtro-item select,
        .filtro-item input {
            width: 100%;
            padding: 8px 12px;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .btn-limpiar {
            padding: 8px 16px;
            background: #6b7280;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .btn-limpiar:hover {
            background: #4b5563;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🚢 Sistema de Gestión de Exportaciones MAGA</h1>
            <p class="subtitle">Panel de control y administración de datos</p>
        </header>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Registros</div>
                <div class="stat-value"><?php echo number_format($stats['total_registros']); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Valor FOB Total</div>
                <div class="stat-value">$<?php echo number_format($stats['total_valor_fob'], 2); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Peso Total (kg)</div>
                <div class="stat-value"><?php echo number_format($stats['total_peso'], 2); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Empresas</div>
                <div class="stat-value"><?php echo number_format($stats['total_empresas']); ?></div>
            </div>
        </div>
        
        <div class="main-content">
            <div class="upload-section">
                <div class="upload-area">
                    <h3 style="margin-bottom: 15px;">📁 Cargar Archivo Excel</h3>
                    <p style="color: #666; margin-bottom: 20px;">Selecciona un archivo .xlsx o .xls con los datos de exportación</p>
                    
                    <form id="uploadForm" enctype="multipart/form-data">
                        <div class="file-input-wrapper">
                            <input type="file" id="excelFile" name="excel_file" class="file-input" accept=".xlsx,.xls">
                            <label for="excelFile" class="file-label">Seleccionar Archivo</label>
                        </div>
                        <div class="file-name" id="fileName"></div>
                        <button type="submit" class="btn btn-success" style="margin-top: 20px;" id="uploadBtn">
                            Cargar Datos
                        </button>
                    </form>
                    
                    <div class="loading" id="loading">
                        <div class="spinner"></div>
                        <p style="margin-top: 15px; color: #666;">Procesando archivo...</p>
                    </div>
                </div>
            </div>
            
            <div class="action-bar">
                <h2 style="color: #333;">Registros de Exportación</h2>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <div class="search-box">
                        <input type="text" class="search-input" id="searchInput" placeholder="Buscar...">
                        <button class="btn btn-primary" onclick="buscar()">Buscar</button>
                    </div>
                    <a href="exportar_excel.php" class="btn btn-success" style="white-space: nowrap;">📥 Exportar</a>
                </div>
            </div>
            
            <!-- Filtros Avanzados -->
            <div class="filtros">
                <div class="filtro-item">
                    <label>País de Destino</label>
                    <select id="filtroPais" onchange="aplicarFiltros()">
                        <option value="">Todos</option>
                    </select>
                </div>
                <div class="filtro-item">
                    <label>Categoría</label>
                    <select id="filtroCategoria" onchange="aplicarFiltros()">
                        <option value="">Todas</option>
                    </select>
                </div>
                <div class="filtro-item">
                    <label>Emisor</label>
                    <select id="filtroEmisor" onchange="aplicarFiltros()">
                        <option value="">Todos</option>
                    </select>
                </div>
                <div style="display: flex; align-items: flex-end;">
                    <button class="btn-limpiar" onclick="limpiarFiltros()">Limpiar Filtros</button>
                </div>
            </div>
            
            <div class="table-wrapper">
                <div id="tableContainer">
                    <!-- La tabla se cargará aquí dinámicamente -->
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal de éxito -->
    <div class="modal" id="successModal">
        <div class="modal-content">
            <div class="success-icon">✓</div>
            <h2 style="margin-bottom: 15px;">¡Éxito!</h2>
            <p id="successMessage" style="color: #666;"></p>
            <button class="btn btn-primary" onclick="closeModal()" style="margin-top: 20px;">Cerrar</button>
        </div>
    </div>
    
    <!-- Modal de detalle -->
    <div class="modal-detalle" id="modalDetalle">
        <div class="modal-detalle-content">
            <h2 style="margin-bottom: 20px; color: #333;">📋 Detalle de Exportación</h2>
            <div id="detalleContent"></div>
            <button class="btn btn-primary" onclick="cerrarDetalle()" style="margin-top: 30px;">Cerrar</button>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>