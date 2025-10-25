<?php
/**
 * Dashboard de Usuario - RegistryWDesign
 * 
 * Página principal para usuarios autenticados
 * con información personal y opciones de cuenta.
 */

// Iniciar sesión
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit;
}

// Incluir conexión para futuras funcionalidades
include 'php/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - RegistryWDesign</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .dashboard-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .user-info {
            background: rgba(40, 40, 40, 0.8);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
        }
        
        .user-info h2 {
            color: #00d0d0;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #00d0d0;
        }
        
        .info-label {
            color: #aaa;
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        
        .info-value {
            color: #f0f0f0;
            font-weight: 600;
        }
        
        .actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-primary {
            background: linear-gradient(145deg, #2a2a2a, #1b1b1b);
            color: #f0f0f0;
        }
        
        .btn-primary:hover {
            background: linear-gradient(145deg, #3a3a3a, #222);
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: linear-gradient(145deg, #4a1a1a, #2a0a0a);
            color: #ff6b6b;
        }
        
        .btn-danger:hover {
            background: linear-gradient(145deg, #5a2a2a, #3a1a1a);
            transform: translateY(-2px);
        }
        
        .welcome-message {
            text-align: center;
            margin-bottom: 30px;
            color: #f0f0f0;
        }
        
        .session-info {
            background: rgba(0, 208, 208, 0.1);
            border: 1px solid rgba(0, 208, 208, 0.3);
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            text-align: center;
            color: #00d0d0;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <section>
        <div class="dashboard-container">
            <div class="welcome-message">
                <h1>🌙 Bienvenido a RegistryWDesign</h1>
                <p>Tu panel de control personal</p>
            </div>
            
            <div class="user-info">
                <h2>👤 Información Personal</h2>
                
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Nombre Completo</div>
                        <div class="info-value"><?php echo htmlspecialchars($_SESSION['nombre'] . ' ' . $_SESSION['apellidos']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Usuario</div>
                        <div class="info-value"><?php echo htmlspecialchars($_SESSION['usuario']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Correo Electrónico</div>
                        <div class="info-value"><?php echo htmlspecialchars($_SESSION['correo']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Teléfono</div>
                        <div class="info-value"><?php echo htmlspecialchars($_SESSION['telefono']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Fecha de Registro</div>
                        <div class="info-value"><?php echo date('d/m/Y', strtotime($_SESSION['fecha_registro'])); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Último Acceso</div>
                        <div class="info-value"><?php echo date('d/m/Y H:i:s', $_SESSION['login_time']); ?></div>
                    </div>
                </div>
                
                <div class="actions">
                    <a href="php/logout.php" class="btn btn-danger">🚪 Cerrar Sesión</a>
                    <a href="register.html" class="btn btn-primary">➕ Nuevo Usuario</a>
                    <a href="login.html" class="btn btn-primary">🔄 Cambiar Usuario</a>
                </div>
                
                <div class="session-info">
                    <p>🕐 Sesión iniciada: <?php echo date('H:i:s', $_SESSION['login_time']); ?></p>
                    <p>🔒 ID de Sesión: <?php echo substr(session_id(), 0, 8) . '...'; ?></p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
