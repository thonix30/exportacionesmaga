<?php
require_once 'auth.php';
requiereAdministrador(); // Solo administradores

require_once 'config.php';

$conn = getConnection();
$mensaje = '';
$tipoMensaje = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    if ($accion === 'crear') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $nombre_completo = trim($_POST['nombre_completo'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $rol = $_POST['rol'] ?? 'usuario';
        
        if (empty($username) || empty($password) || empty($nombre_completo) || empty($email)) {
            $mensaje = 'Todos los campos son obligatorios';
            $tipoMensaje = 'error';
        } else {
            try {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("
                    INSERT INTO usuarios (username, password, nombre_completo, email, rol, creado_por) 
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$username, $passwordHash, $nombre_completo, $email, $rol, $_SESSION['user_id']]);
                $mensaje = 'Usuario creado exitosamente';
                $tipoMensaje = 'success';
            } catch (\Exception $e) {
                $mensaje = 'Error al crear usuario: ' . $e->getMessage();
                $tipoMensaje = 'error';
            }
        }
    } elseif ($accion === 'toggle') {
        $userId = $_POST['user_id'] ?? 0;
        try {
            $stmt = $conn->prepare("UPDATE usuarios SET activo = NOT activo WHERE id = ?");
            $stmt->execute([$userId]);
            $mensaje = 'Estado del usuario actualizado';
            $tipoMensaje = 'success';
        } catch (\Exception $e) {
            $mensaje = 'Error al actualizar usuario';
            $tipoMensaje = 'error';
        }
    } elseif ($accion === 'cambiar_password') {
        $userId = $_POST['user_id'] ?? 0;
        $newPassword = $_POST['new_password'] ?? '';
        
        if (!empty($newPassword)) {
            try {
                $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
                $stmt->execute([$passwordHash, $userId]);
                $mensaje = 'Contraseña actualizada exitosamente';
                $tipoMensaje = 'success';
            } catch (\Exception $e) {
                $mensaje = 'Error al cambiar contraseña';
                $tipoMensaje = 'error';
            }
        }
    }
}

// Obtener lista de usuarios
$stmt = $conn->query("
    SELECT u.*, 
           (SELECT username FROM usuarios WHERE id = u.creado_por) as creador
    FROM usuarios u 
    ORDER BY u.fecha_creacion DESC
");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - MAGA</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .user-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }
        
        .badge-admin {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .badge-user {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-active {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            padding: 40px;
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 8px;
        }
        
        .form-input, .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
        }
        
        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 2px;
            white-space: nowrap;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
            color: white;
            box-shadow: 0 2px 10px rgba(239, 68, 68, 0.3);
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%);
            color: white;
            box-shadow: 0 2px 10px rgba(16, 185, 129, 0.3);
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        }
        
        .btn-action:active {
            transform: translateY(0);
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
        }
        
        .alert-error {
            background: #fee2e2;
            border: 2px solid #ef4444;
            color: #991b1b;
        }
        
        .alert-success {
            background: #d1fae5;
            border: 2px solid #10b981;
            color: #065f46;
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
        }
        
        .btn-nuevo-usuario {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.3);
        }
        
        .btn-nuevo-usuario:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(16, 185, 129, 0.4);
            background: linear-gradient(135deg, #059669 0%, var(--success) 100%);
        }
        
        .btn-nuevo-usuario:active {
            transform: translateY(0);
        }
        
        @keyframes pulse-green {
            0%, 100% { box-shadow: 0 5px 20px rgba(16, 185, 129, 0.3); }
            50% { box-shadow: 0 5px 30px rgba(16, 185, 129, 0.5); }
        }
        
        .btn-nuevo-usuario {
            animation: pulse-green 2s ease-in-out infinite;
        }
        
        .btn-nuevo-usuario:hover {
            animation: none;
        }
        
        .btn-icon {
            width: 18px;
            height: 18px;
            stroke-width: 2.5;
        }
    </style>
</head>
<body>
    <div class="background-gradient"></div>
    
    <div class="container">
        <header class="header-modern">
            <div class="header-content">
                <div class="header-icon">👥</div>
                <div>
                    <h1 class="header-title">Gestión de Usuarios</h1>
                    <p class="header-subtitle">Panel de administración - MAGA</p>
                </div>
            </div>
            <div class="header-badge">
                <span class="badge-pulse"></span>
                <?php echo getNombreUsuario(); ?>
            </div>
        </header>
        
        <div style="margin-bottom: 30px; display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="index.php" class="btn-back">← Volver al inicio</a>
            <button onclick="mostrarModal('modalNuevo')" class="btn-nuevo-usuario">
                <svg class="btn-icon" viewBox="0 0 24 24" fill="none">
                    <path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Nuevo Usuario
            </button>
        </div>
        
        <?php if (!empty($mensaje)): ?>
        <div class="alert alert-<?php echo $tipoMensaje; ?>" style="margin-bottom: 20px;">
            <?php echo $tipoMensaje === 'success' ? '✓' : '⚠️'; ?> <?php echo htmlspecialchars($mensaje); ?>
        </div>
        <?php endif; ?>
        
        <div class="main-content">
            <div class="table-container-modern">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Nombre Completo</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Último Acceso</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?php echo $usuario['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($usuario['username']); ?></strong></td>
                            <td><?php echo htmlspecialchars($usuario['nombre_completo']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                            <td>
                                <span class="user-badge <?php echo $usuario['rol'] === 'administrador' ? 'badge-admin' : 'badge-user'; ?>">
                                    <?php echo $usuario['rol'] === 'administrador' ? '👑 Admin' : '👤 Usuario'; ?>
                                </span>
                            </td>
                            <td>
                                <span class="user-badge <?php echo $usuario['activo'] ? 'badge-active' : 'badge-inactive'; ?>">
                                    <?php echo $usuario['activo'] ? '✓ Activo' : '✗ Inactivo'; ?>
                                </span>
                            </td>
                            <td><?php echo $usuario['ultimo_acceso'] ? date('d/m/Y H:i', strtotime($usuario['ultimo_acceso'])) : 'Nunca'; ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="accion" value="toggle">
                                    <input type="hidden" name="user_id" value="<?php echo $usuario['id']; ?>">
                                    <button type="submit" class="btn-action btn-primary" title="<?php echo $usuario['activo'] ? 'Desactivar usuario' : 'Activar usuario'; ?>">
                                        <?php if ($usuario['activo']): ?>
                                            <svg viewBox="0 0 24 24" fill="none" style="width: 14px; height: 14px;">
                                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                                                <path d="M15 9l-6 6M9 9l6 6" stroke="currentColor" stroke-width="2"/>
                                            </svg>
                                            Desactivar
                                        <?php else: ?>
                                            <svg viewBox="0 0 24 24" fill="none" style="width: 14px; height: 14px;">
                                                <path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                            Activar
                                        <?php endif; ?>
                                    </button>
                                </form>
                                <button onclick="mostrarCambiarPassword(<?php echo $usuario['id']; ?>)" class="btn-action btn-success" title="Cambiar contraseña">
                                    <svg viewBox="0 0 24 24" fill="none" style="width: 14px; height: 14px;">
                                        <rect x="3" y="11" width="18" height="11" rx="2" stroke="currentColor" stroke-width="2"/>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                    Contraseña
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Modal Nuevo Usuario -->
    <div class="modal" id="modalNuevo">
        <div class="modal-content">
            <h2>
                <svg viewBox="0 0 24 24" fill="none" style="width: 28px; height: 28px; stroke: var(--success);">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2"/>
                    <circle cx="8.5" cy="7" r="4" stroke="currentColor" stroke-width="2"/>
                    <line x1="20" y1="8" x2="20" y2="14" stroke="currentColor" stroke-width="2"/>
                    <line x1="23" y1="11" x2="17" y2="11" stroke="currentColor" stroke-width="2"/>
                </svg>
                Crear Nuevo Usuario
            </h2>
            <form method="POST">
                <input type="hidden" name="accion" value="crear">
                
                <div class="form-group">
                    <label>Usuario</label>
                    <input type="text" name="username" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label>Nombre Completo</label>
                    <input type="text" name="nombre_completo" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label>Rol</label>
                    <select name="rol" class="form-select" required>
                        <option value="usuario">👤 Usuario (Solo lectura)</option>
                        <option value="administrador">👑 Administrador (Todos los permisos)</option>
                    </select>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="submit" class="btn-modal btn-modal-success">
                        <svg viewBox="0 0 24 24" fill="none" style="width: 18px; height: 18px;">
                            <path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        Crear Usuario
                    </button>
                    <button type="button" onclick="cerrarModal('modalNuevo')" class="btn-modal btn-modal-cancel">
                        <svg viewBox="0 0 24 24" fill="none" style="width: 18px; height: 18px;">
                            <path d="M6 18L18 6M6 6l12 12" stroke="currentColor" stroke-width="2"/>
                        </svg>
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Modal Cambiar Contraseña -->
    <div class="modal" id="modalPassword">
        <div class="modal-content">
            <h2>
                <svg viewBox="0 0 24 24" fill="none" style="width: 28px; height: 28px; stroke: var(--warning);">
                    <rect x="3" y="11" width="18" height="11" rx="2" stroke="currentColor" stroke-width="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" stroke="currentColor" stroke-width="2"/>
                </svg>
                Cambiar Contraseña
            </h2>
            <form method="POST">
                <input type="hidden" name="accion" value="cambiar_password">
                <input type="hidden" name="user_id" id="password_user_id">
                
                <div class="form-group">
                    <label>Nueva Contraseña</label>
                    <input type="password" name="new_password" class="form-input" required>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="submit" class="btn-modal btn-modal-success">
                        <svg viewBox="0 0 24 24" fill="none" style="width: 18px; height: 18px;">
                            <path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        Cambiar
                    </button>
                    <button type="button" onclick="cerrarModal('modalPassword')" class="btn-modal btn-modal-cancel">
                        <svg viewBox="0 0 24 24" fill="none" style="width: 18px; height: 18px;">
                            <path d="M6 18L18 6M6 6l12 12" stroke="currentColor" stroke-width="2"/>
                        </svg>
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function mostrarModal(id) {
            document.getElementById(id).classList.add('active');
        }
        
        function cerrarModal(id) {
            document.getElementById(id).classList.remove('active');
        }
        
        function mostrarCambiarPassword(userId) {
            document.getElementById('password_user_id').value = userId;
            mostrarModal('modalPassword');
        }
        
        // Cerrar modal al hacer clic fuera
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    cerrarModal(this.id);
                }
            });
        });
    </script>
</body>
</html>