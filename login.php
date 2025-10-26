<?php
require_once 'bootstrap.php'; // VULNERABLE: Enables debug mode
session_start(); // VULNERABLE: No se configuran flags seguros de cookie
require_once 'functions.php';

$config = getConfig();
$error = '';

// Check if already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: admin.php');
    exit;
}

// Process login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // VULNERABLE: Comparación directa sin hash
    // VULNERABLE: No hay rate limiting
    // VULNERABLE: Credenciales en texto plano en config.php
    if (isset($config['users'][$username])) {
        if ($config['users'][$username] === $password) {
            // VULNERABLE: No se regenera el session ID
            // VULNERABLE: No se configuran flags de cookie seguros
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $username;
            
            header('Location: admin.php');
            exit;
        }
    }
    
    $error = 'Usuario o contraseña incorrectos';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo h($config['site_name']); ?></title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h1 {
            color: #667eea;
            margin-bottom: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-login:hover {
            background: #764ba2;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
        }
        .security-warning {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
            font-size: 0.9em;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #667eea;
            text-decoration: none;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="login-container">
            <div class="login-header">
                <h1>🔐 Iniciar Sesión</h1>
                <p>Panel de Administración</p>
            </div>

            <div class="security-warning">
                ⚠️ <strong>VULNERABILIDAD:</strong> Este login no usa password hashing, 
                tiene credenciales en texto plano, sin rate limiting ni protección CSRF.
            </div>

            <?php if ($error): ?>
                <div class="error-message">
                    <?php echo h($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Usuario</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required
                        autofocus
                        placeholder="Ingresa tu usuario"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        placeholder="Ingresa tu contraseña"
                    >
                </div>

                <button type="submit" class="btn-login">
                    Iniciar Sesión
                </button>

                <div class="back-link">
                    <a href="index.php">← Volver al inicio</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

