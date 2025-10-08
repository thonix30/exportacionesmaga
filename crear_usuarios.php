<?php
// ========================================
// SCRIPT PARA CREAR USUARIOS INICIALES
// ========================================
// Ejecutar este archivo SOLO UNA VEZ después de crear la tabla usuarios

require_once 'config.php';

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Crear Usuarios Iniciales</title>
    <link rel='stylesheet' href='styles.css'>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .setup-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            max-width: 600px;
            width: 100%;
        }
        .setup-title {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 20px;
            text-align: center;
        }
        .setup-icon {
            font-size: 60px;
            text-align: center;
            margin-bottom: 20px;
        }
        .result {
            padding: 15px;
            border-radius: 10px;
            margin: 10px 0;
            font-weight: 600;
        }
        .success {
            background: #d1fae5;
            border: 2px solid #10b981;
            color: #065f46;
        }
        .error {
            background: #fee2e2;
            border: 2px solid #ef4444;
            color: #991b1b;
        }
        .info {
            background: #e0f2fe;
            border: 2px solid #3b82f6;
            color: #1e40af;
        }
        .credentials {
            background: #f9fafb;
            border: 2px solid var(--border);
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
        }
        .credentials h3 {
            color: var(--primary);
            margin-bottom: 15px;
        }
        .credentials p {
            margin: 8px 0;
            font-size: 14px;
        }
        .credentials code {
            background: white;
            padding: 4px 8px;
            border-radius: 5px;
            color: var(--primary);
            font-weight: 700;
        }
        .btn-login {
            display: inline-block;
            padding: 15px 30px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            margin-top: 20px;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class='background-gradient'></div>
    <div class='setup-container'>
        <div class='setup-icon'>🔧</div>
        <h1 class='setup-title'>Configuración Inicial del Sistema</h1>
";

try {
    $conn = getConnection();
    
    // Verificar si ya existen usuarios
    $checkStmt = $conn->query("SELECT COUNT(*) as total FROM usuarios");
    $check = $checkStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($check['total'] > 0) {
        echo "<div class='result info'>
            ℹ️ Ya existen {$check['total']} usuarios en el sistema.<br>
            No es necesario ejecutar este script nuevamente.
        </div>";
        echo "<div style='text-align: center;'>
            <a href='login.php' class='btn-login'>Ir al Login</a>
        </div>";
    } else {
        // Crear usuario administrador
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmtAdmin = $conn->prepare("
            INSERT INTO usuarios (username, password, nombre_completo, email, rol, activo) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmtAdmin->execute([
            'admin',
            $adminPassword,
            'Administrador del Sistema',
            'admin@maga.gob.gt',
            'administrador',
            1
        ]);
        
        echo "<div class='result success'>
            ✓ Usuario Administrador creado exitosamente
        </div>";
        
        // Crear usuario normal
        $userPassword = password_hash('usuario123', PASSWORD_DEFAULT);
        $stmtUser = $conn->prepare("
            INSERT INTO usuarios (username, password, nombre_completo, email, rol, activo) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmtUser->execute([
            'usuario',
            $userPassword,
            'Usuario de Consulta',
            'usuario@maga.gob.gt',
            'usuario',
            1
        ]);
        
        echo "<div class='result success'>
            ✓ Usuario Normal creado exitosamente
        </div>";
        
        echo "
        <div class='credentials'>
            <h3>🔐 Credenciales de Acceso</h3>
            <p><strong>👑 Administrador:</strong></p>
            <p>Usuario: <code>admin</code></p>
            <p>Contraseña: <code>admin123</code></p>
            <hr style='margin: 15px 0; border: 1px solid var(--border);'>
            <p><strong>👤 Usuario Normal:</strong></p>
            <p>Usuario: <code>usuario</code></p>
            <p>Contraseña: <code>usuario123</code></p>
        </div>
        
        <div class='result info' style='margin-top: 20px;'>
            ⚠️ <strong>IMPORTANTE:</strong> Cambia estas contraseñas después del primer acceso.
        </div>
        
        <div style='text-align: center;'>
            <a href='login.php' class='btn-login'>Ir al Login →</a>
        </div>
        
        <div class='result info' style='margin-top: 20px;'>
            <strong>📝 Nota:</strong> Este script solo debe ejecutarse una vez. 
            Puedes eliminarlo después de completar la configuración.
        </div>
        ";
    }
    
} catch (Exception $e) {
    echo "<div class='result error'>
        ❌ Error al crear usuarios: " . htmlspecialchars($e->getMessage()) . "
    </div>";
    echo "<div class='result info' style='margin-top: 20px;'>
        <strong>Posible solución:</strong><br>
        1. Verifica que la tabla 'usuarios' existe en la base de datos<br>
        2. Ejecuta el archivo 'usuarios.sql' en phpMyAdmin<br>
        3. Recarga esta página
    </div>";
}

echo "
    </div>
</body>
</html>";
?>