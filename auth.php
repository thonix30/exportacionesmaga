<?php
// ========================================
// MIDDLEWARE DE AUTENTICACIÓN
// ========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Función para verificar si el usuario es administrador
function esAdministrador() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'administrador';
}

// Función para verificar si el usuario puede cargar archivos
function puedeCargarArchivos() {
    return esAdministrador();
}

// Función para obtener el nombre del usuario actual
function getNombreUsuario() {
    return $_SESSION['nombre_completo'] ?? 'Usuario';
}

// Función para obtener el rol del usuario
function getRolUsuario() {
    return $_SESSION['rol'] ?? 'usuario';
}

// Función para requerir permisos de administrador
function requiereAdministrador() {
    if (!esAdministrador()) {
        http_response_code(403);
        die('
            <!DOCTYPE html>
            <html lang="es">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Acceso Denegado</title>
                <link rel="stylesheet" href="styles.css">
                <style>
                    body {
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        min-height: 100vh;
                    }
                    .error-container {
                        text-align: center;
                        padding: 40px;
                        background: white;
                        border-radius: 20px;
                        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
                        max-width: 500px;
                    }
                    .error-icon {
                        font-size: 80px;
                        margin-bottom: 20px;
                    }
                    .error-title {
                        font-size: 32px;
                        font-weight: 800;
                        color: var(--danger);
                        margin-bottom: 15px;
                    }
                    .error-message {
                        font-size: 16px;
                        color: var(--text-light);
                        margin-bottom: 30px;
                    }
                    .btn-back {
                        display: inline-block;
                        padding: 12px 30px;
                        background: var(--primary);
                        color: white;
                        text-decoration: none;
                        border-radius: 10px;
                        font-weight: 600;
                        transition: all 0.3s ease;
                    }
                    .btn-back:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
                    }
                </style>
            </head>
            <body>
                <div class="background-gradient"></div>
                <div class="error-container">
                    <div class="error-icon">🚫</div>
                    <h1 class="error-title">Acceso Denegado</h1>
                    <p class="error-message">
                        No tienes permisos para acceder a esta sección.<br>
                        Esta función está restringida solo para administradores.
                    </p>
                    <a href="index.php" class="btn-back">← Volver al Inicio</a>
                </div>
            </body>
            </html>
        ');
    }
}
?>