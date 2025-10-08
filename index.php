<?php
require_once 'auth.php'; // Verificar autenticación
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
    <title>Sistema de Gestión de Exportaciones - MAGA</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="background-gradient"></div>
    
    <div class="container">
        <!-- Header Mejorado -->
        <header class="header-modern">
            <div class="header-content">
                <div class="header-icon">🚢</div>
                <div>
                    <h1 class="header-title">Sistema de Gestión de Exportaciones</h1>
                    <p class="header-subtitle">Ministerio de Agricultura, Ganadería y Alimentación - MAGA</p>
                </div>
            </div>
            <div class="header-badge">
                <span class="badge-pulse"></span>
                <div class="user-menu">
                    <span class="user-name"><?php echo getNombreUsuario(); ?></span>
                    <div class="user-dropdown">
                        <div class="user-role">
                            <?php if (esAdministrador()): ?>
                                👑 Administrador
                            <?php else: ?>
                                👤 Usuario
                            <?php endif; ?>
                        </div>
                        <?php if (esAdministrador()): ?>
                        <a href="usuarios.php" class="dropdown-item">👥 Gestionar Usuarios</a>
                        <?php endif; ?>
                        <a href="logout.php" class="dropdown-item">🚪 Cerrar Sesión</a>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Estadísticas Mejoradas -->
        <div class="stats-grid-modern">
            <div class="stat-card-modern stat-primary">
                <div class="stat-icon">📦</div>
                <div class="stat-info">
                    <div class="stat-label">Total Registros</div>
                    <div class="stat-value"><?php echo number_format($stats['total_registros']); ?></div>
                    <div class="stat-change">Exportaciones registradas</div>
                </div>
            </div>
            
            <div class="stat-card-modern stat-success">
                <div class="stat-icon">💰</div>
                <div class="stat-info">
                    <div class="stat-label">Valor FOB Total</div>
                    <div class="stat-value">$<?php echo number_format($stats['total_valor_fob'], 2); ?></div>
                    <div class="stat-change">Millones en exportaciones</div>
                </div>
            </div>
            
            <div class="stat-card-modern stat-warning">
                <div class="stat-icon">⚖️</div>
                <div class="stat-info">
                    <div class="stat-label">Peso Total</div>
                    <div class="stat-value"><?php echo number_format($stats['total_peso'], 0); ?></div>
                    <div class="stat-change">Kilogramos exportados</div>
                </div>
            </div>
            
            <div class="stat-card-modern stat-info">
                <div class="stat-icon">🏢</div>
                <div class="stat-info">
                    <div class="stat-label">Empresas</div>
                    <div class="stat-value"><?php echo number_format($stats['total_empresas']); ?></div>
                    <div class="stat-change">Exportadores activos</div>
                </div>
            </div>
        </div>
        
        <!-- Sección de Carga Mejorada (Solo Administradores) -->
        <div class="main-content">
            <?php if (puedeCargarArchivos()): ?>
            <div class="upload-section-modern">
                <div class="upload-header">
                    <div class="upload-icon-large">📁</div>
                    <h3>Cargar Archivo Excel</h3>
                    <p>Arrastra tu archivo aquí o haz clic para seleccionarlo</p>
                </div>
                
                <form id="uploadForm" enctype="multipart/form-data" class="upload-form-modern">
                    <div class="file-drop-area" id="fileDropArea">
                        <input type="file" id="excelFile" name="excel_file" class="file-input" accept=".xlsx,.xls">
                        <label for="excelFile" class="file-label-modern">
                            <svg class="upload-icon" viewBox="0 0 24 24" fill="none">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" stroke="currentColor" stroke-width="2"/>
                                <polyline points="17 8 12 3 7 8" stroke="currentColor" stroke-width="2"/>
                                <line x1="12" y1="3" x2="12" y2="15" stroke="currentColor" stroke-width="2"/>
                            </svg>
                            <span class="file-label-text">Selecciona un archivo .xlsx o .xls</span>
                        </label>
                    </div>
                    
                    <div class="file-name-modern" id="fileName"></div>
                    
                    <button type="submit" class="btn-upload-modern" id="uploadBtn">
                        <span>📤 Cargar y Procesar</span>
                    </button>
                </form>
                
                <div class="loading-modern" id="loading">
                    <div class="spinner-modern"></div>
                    <p>Procesando archivo...</p>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Búsqueda y Filtros Mejorados -->
            <div class="controls-section">
                <div class="search-section-modern">
                    <h2 class="section-title">📋 Registros de Exportación</h2>
                    <div class="search-and-export">
                        <div class="search-box-modern">
                            <svg class="search-icon" viewBox="0 0 24 24" fill="none">
                                <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/>
                                <path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2"/>
                            </svg>
                            <input type="text" class="search-input-modern" id="searchInput" placeholder="Buscar empresa, producto, certificado...">
                            <button class="btn-search-modern" onclick="buscar()">Buscar</button>
                        </div>
                        <a href="reportes.php" class="btn-reports-modern">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z" stroke="currentColor" stroke-width="2"/>
                            </svg>
                            Ver Reportes
                        </a>
                        <a href="exportar_excel.php" class="btn-export-modern">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3" stroke="currentColor" stroke-width="2"/>
                            </svg>
                            Exportar Excel
                        </a>
                    </div>
                </div>
                
                <!-- Filtros Avanzados -->
                <div class="filters-modern">
                    <div class="filter-item">
                        <label>📅 Fecha Desde</label>
                        <input type="date" id="fechaDesde" onchange="aplicarFiltros()">
                    </div>
                    <div class="filter-item">
                        <label>📅 Fecha Hasta</label>
                        <input type="date" id="fechaHasta" onchange="aplicarFiltros()">
                    </div>
                    <div class="filter-item">
                        <label>🌍 País Destino</label>
                        <select id="filtroPais" onchange="aplicarFiltros()">
                            <option value="">Todos los países</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <label>📦 Categoría</label>
                        <select id="filtroCategoria" onchange="aplicarFiltros()">
                            <option value="">Todas las categorías</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <label>✍️ Emisor</label>
                        <select id="filtroEmisor" onchange="aplicarFiltros()">
                            <option value="">Todos los emisores</option>
                        </select>
                    </div>
                    <div class="filter-item-button">
                        <button class="btn-clear-filters" onclick="limpiarFiltros()">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M6 18L18 6M6 6l12 12" stroke="currentColor" stroke-width="2"/>
                            </svg>
                            Limpiar
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Tabla Responsive -->
            <div class="table-container-modern">
                <div id="tableContainer">
                    <!-- La tabla se cargará aquí dinámicamente -->
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal de éxito mejorado -->
    <div class="modal-modern" id="successModal">
        <div class="modal-content-modern">
            <div class="success-animation">
                <svg class="checkmark" viewBox="0 0 52 52">
                    <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none"/>
                    <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                </svg>
            </div>
            <h2>¡Proceso Exitoso!</h2>
            <p id="successMessage"></p>
            <button class="btn-modal-close" onclick="closeModal()">Cerrar</button>
        </div>
    </div>
    
    <!-- Modal de detalle mejorado -->
    <div class="modal-modern" id="modalDetalle">
        <div class="modal-content-modern modal-detalle-large">
            <div class="modal-header">
                <h2>📋 Detalle de Exportación</h2>
                <button class="btn-close-icon" onclick="cerrarDetalle()">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </button>
            </div>
            <div id="detalleContent" class="detalle-content-modern"></div>
        </div>
    </div>
    
    <footer class="footer-modern">
        <p>© 2025 MAGA - Ministerio de Agricultura, Ganadería y Alimentación</p>
        <p>Sistema de Gestión de Exportaciones v1.0</p>
    </footer>
    
    <script src="script.js"></script>
</body>
</html>