<?php
/**
 * Debug Page - VULNERABLE
 * This page exposes sensitive server information
 * NEVER deploy this in production!
 */

require_once 'bootstrap.php';

$config = getConfig();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Information - <?php echo h($config['site_name']); ?></title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .debug-section {
            background: white;
            margin: 20px 0;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .debug-section h2 {
            color: #dc3545;
            border-bottom: 2px solid #dc3545;
            padding-bottom: 10px;
        }
        .debug-code {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 20px;
            border-radius: 5px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
        }
        .debug-warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-bottom: 20px;
        }
        .debug-links {
            background: #e7f3ff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .debug-links a {
            display: inline-block;
            margin: 5px 10px;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .debug-links a:hover {
            background: #764ba2;
        }
    </style>
</head>
<body style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <header>
            <h1>🐛 Debug Information</h1>
            <nav>
                <a href="index.php">Inicio</a>
                <a href="add.php">Nuevo Post</a>
                <a href="admin.php">Admin</a>
            </nav>
        </header>

        <main>
            <div class="debug-warning">
                ⚠️ <strong>VULNERABILIDAD:</strong> Esta página expone información sensible del servidor. 
                Nunca desplegar en producción.
            </div>

            <div class="debug-links">
                <h2>🔗 Enlaces de Debug:</h2>
                <a href="?vars=1">Ver $_SERVER</a>
                <a href="?phpinfo=1">Ver phpinfo()</a>
                <a href="?env=1">Ver Variables de Entorno</a>
                <a href="?config=1">Ver Configuración</a>
                <a href="index.php?debug=1">Modo Debug en Index</a>
                <a href="add.php?debug=1">Modo Debug en Add</a>
            </div>

            <?php if (isset($_GET['vars'])): ?>
                <div class="debug-section">
                    <h2>🔍 $_SERVER Variables</h2>
                    <div class="debug-code">
<?php var_dump($_SERVER); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['phpinfo'])): ?>
                <div class="debug-section">
                    <h2>🐘 PHP Info</h2>
                    <?php phpinfo(); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['env'])): ?>
                <div class="debug-section">
                    <h2>🌍 Environment Variables</h2>
                    <div class="debug-code">
<?php
echo "\nENV:\n";
print_r($_ENV);

echo "\n\nSERVER:\n";
foreach ($_SERVER as $key => $value) {
    if (strpos($key, 'ENV') !== false || strpos($key, 'PATH') !== false) {
        echo "$key: $value\n";
    }
}
?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['config'])): ?>
                <div class="debug-section">
                    <h2>⚙️ Configuration</h2>
                    <div class="debug-code">
<?php
echo "PHP Version: " . phpversion() . "\n";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "\n";
echo "Script Filename: " . $_SERVER['SCRIPT_FILENAME'] . "\n";
echo "Script Name: " . $_SERVER['SCRIPT_NAME'] . "\n";
echo "Request URI: " . $_SERVER['REQUEST_URI'] . "\n";
echo "Server Name: " . $_SERVER['SERVER_NAME'] . "\n";
echo "Server Addr: " . $_SERVER['SERVER_ADDR'] . "\n";
echo "Server Port: " . $_SERVER['SERVER_PORT'] . "\n";
echo "HTTP Host: " . $_SERVER['HTTP_HOST'] . "\n";
echo "User: " . (isset($_SERVER['USER']) ? $_SERVER['USER'] : 'N/A') . "\n";
echo "\nLoaded Configuration:\n";
print_r($config);
?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="debug-section">
                <h2>ℹ️ Información General</h2>
                <ul style="line-height: 2;">
                    <li><strong>PHP Version:</strong> <?php echo phpversion(); ?></li>
                    <li><strong>Server Software:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'N/A'; ?></li>
                    <li><strong>Document Root:</strong> <?php echo $_SERVER['DOCUMENT_ROOT']; ?></li>
                    <li><strong>Script Path:</strong> <?php echo __FILE__; ?></li>
                    <li><strong>Working Directory:</strong> <?php echo getcwd(); ?></li>
                    <li><strong>Error Reporting:</strong> <?php echo ini_get('error_reporting'); ?></li>
                    <li><strong>Display Errors:</strong> <?php echo ini_get('display_errors'); ?></li>
                </ul>
            </div>

            <div class="debug-section">
                <h2>⚠️ URLs de Explotación</h2>
                <ul style="font-family: monospace; font-size: 0.9em;">
                    <li><a href="?vars=1">?vars=1</a> - Exponer $_SERVER</li>
                    <li><a href="?phpinfo=1">?phpinfo=1</a> - Exponer phpinfo()</li>
                    <li><a href="?env=1">?env=1</a> - Exponer variables de entorno</li>
                    <li><a href="?config=1">?config=1</a> - Exponer configuración</li>
                    <li><a href="index.php?debug=1">index.php?debug=1</a> - Debug en index</li>
                    <li><a href="?error=test">?error=test</a> - Generar error de prueba</li>
                </ul>
            </div>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <?php echo h($config['site_name']); ?></p>
        </footer>
    </div>
</body>
</html>

