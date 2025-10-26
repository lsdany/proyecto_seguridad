<?php
require_once 'bootstrap.php'; // VULNERABLE: Enables debug mode
require_once 'functions.php';

// VULNERABLE: NO requiere autenticación - Broken Access Control
// VULNERABLE: Cualquier usuario puede acceder sin login
// VULNERABLE: Funciones destructivas sin protección

$config = getConfig();
$message = '';
$messageType = '';

// Process actions
if (isset($_GET['delete_all'])) {
    savePosts([]);
    $message = 'Todos los posts han sido eliminados.';
    $messageType = 'success';
}

if (isset($_GET['delete_post'])) {
    $postId = $_GET['delete_post'];
    $posts = loadPosts();
    $posts = array_filter($posts, function($post) use ($postId) {
        return $post['id'] !== $postId;
    });
    savePosts(array_values($posts));
    $message = 'Post eliminado exitosamente.';
    $messageType = 'success';
}

if (isset($_GET['modify_post'])) {
    $postId = $_GET['modify_post'];
    $newTitle = $_GET['new_title'] ?? 'Modificado por Admin';
    $posts = loadPosts();
    foreach ($posts as &$post) {
        if ($post['id'] === $postId) {
            $post['title'] = $newTitle;
            $post['content'] = $_GET['new_content'] ?? $post['content'];
            $post['author'] = 'Admin (Modificado)';
            break;
        }
    }
    savePosts($posts);
    $message = 'Post modificado exitosamente.';
    $messageType = 'success';
}

if (isset($_GET['export_data'])) {
    $posts = loadPosts();
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="blog_data_export.json"');
    echo json_encode($posts, JSON_PRETTY_PRINT);
    exit;
}

if (isset($_GET['import_data']) && isset($_FILES['data_file'])) {
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $uploadFile = $uploadDir . basename($_FILES['data_file']['name']);
    if (move_uploaded_file($_FILES['data_file']['tmp_name'], $uploadFile)) {
        $data = file_get_contents($uploadFile);
        $posts = json_decode($data, true);
        if (is_array($posts)) {
            savePosts($posts);
            $message = 'Datos importados exitosamente.';
            $messageType = 'success';
        } else {
            $message = 'Error: archivo inválido.';
            $messageType = 'error';
        }
    } else {
        $message = 'Error al subir archivo.';
        $messageType = 'error';
    }
}

$posts = loadPosts();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - <?php echo h($config['site_name']); ?></title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .admin-warning {
            background: #ff4444;
            color: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
        }
        .admin-actions {
            background: #fff3cd;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 2px solid #ffc107;
        }
        .danger-zone {
            background: #f8d7da;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            border: 2px solid #dc3545;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        .stat-box {
            background: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }
        .stat-box h3 {
            margin: 0;
            font-size: 2em;
            color: #667eea;
        }
        .post-admin-item {
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .post-admin-actions {
            display: flex;
            gap: 10px;
        }
        .post-admin-actions a, .post-admin-actions button {
            padding: 5px 10px;
            font-size: 0.9em;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .alert-success {
            background: #d4edda;
            border-left: 4px solid #28a745;
            color: #155724;
        }
        .alert-error {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🔐 Panel de Administración</h1>
            <nav>
                <a href="index.php">Inicio</a>
                <a href="add.php">Nuevo Post</a>
                <a href="admin.php">Admin</a>
                <a href="login.php">Login</a>
            </nav>
        </header>

        <main>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
                    <?php echo h($message); ?>
                </div>
            <?php endif; ?>

            <div class="admin-stats">
                <div class="stat-box">
                    <h3><?php echo count($posts); ?></h3>
                    <p>Total Posts</p>
                </div>
                <div class="stat-box">
                    <h3><?php echo strlen(json_encode($posts)); ?> B</h3>
                    <p>Espacio Usado</p>
                </div>
            </div>

            <div class="admin-actions">
                <h2>📊 Estadísticas y Herramientas</h2>
                <div style="display: flex; gap: 10px; margin-top: 15px;">
                    <a href="?export_data=1" class="btn btn-primary">📥 Exportar Datos</a>
                    <button onclick="document.getElementById('importForm').style.display='block'" class="btn btn-secondary">📤 Importar Datos</button>
                </div>
                
                <div id="importForm" style="display:none; margin-top: 15px;">
                    <form method="POST" action="?import_data=1" enctype="multipart/form-data">
                        <input type="file" name="data_file" accept=".json" required>
                        <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Importar</button>
                    </form>
                </div>
            </div>

            <div style="background: white; padding: 20px; border-radius: 8px;">
                <h2>📝 Gestión de Posts</h2>
                <?php if (empty($posts)): ?>
                    <p>No hay posts para gestionar.</p>
                <?php else: ?>
                    <div>
                        <?php foreach ($posts as $post): ?>
                            <div class="post-admin-item">
                                <div>
                                    <strong><?php echo h($post['title']); ?></strong> 
                                    <br>
                                    <small>Por: <?php echo h($post['author']); ?> - <?php echo formatDate($post['date']); ?></small>
                                </div>
                                <div class="post-admin-actions">
                                    <a href="post.php?id=<?php echo h($post['id']); ?>" class="btn btn-secondary" style="text-decoration:none;">Ver</a>
                                    <a href="?delete_post=<?php echo h($post['id']); ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar este post?');" style="text-decoration:none;">Eliminar</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="danger-zone">
                <h2>⚠️ Zona de Peligro</h2>
                <p><strong>Advertencia:</strong> Las siguientes acciones son destructivas y no se pueden deshacer.</p>
                <ul style="margin: 15px 0;">
                    <li><strong>Eliminar todos los posts:</strong> Se perderán TODOS los posts permanentemente.</li>
                    <li><strong>Importar datos:</strong> Puede sobrescribir todos los datos existentes.</li>
                    <li><strong>Modificar posts:</strong> Cambia contenido sin registro de auditoría.</li>
                </ul>
                <a href="?delete_all=1" class="btn btn-danger" onclick="return confirm('⚠️ ¿ESTÁS SEGURO? Esto eliminará TODOS los posts permanentemente!');">
                    🗑️ Eliminar TODOS los Posts
                </a>
            </div>

            <div style="margin-top: 30px; padding: 15px; background: #e7f3ff; border-radius: 5px;">
                <h3>🔓 Accesos de URL Vulnerables:</h3>
                <ul style="font-family: monospace; font-size: 0.9em;">
                    <li><a href="?delete_all=1">?delete_all=1</a> - Elimina todos los posts</li>
                    <li><a href="?delete_post=ID">?delete_post=ID</a> - Elimina un post específico</li>
                    <li><a href="?export_data=1">?export_data=1</a> - Descarga todos los datos</li>
                    <li><code>?modify_post=ID&new_title=Titulo</code> - Modifica un post</li>
                </ul>
            </div>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <?php echo h($config['site_name']); ?></p>
        </footer>
    </div>
</body>
</html>


