<?php
require_once 'bootstrap.php'; // VULNERABLE: Enables debug mode
require_once 'functions.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $content = isset($_POST['content']) ? trim($_POST['content']) : '';
    $author = isset($_POST['author']) ? trim($_POST['author']) : '';
    
    if (empty($title)) {
        $errors[] = 'Titulo es requerido';
    }
    
    if (empty($content)) {
        $errors[] = 'El contenido es requerido';
    }
    
    if (empty($errors)) {
        addPost($title, $content, $author ?: null);
        $success = true;
        header('Location: index.php');
        exit;
    }
}

$config = getConfig();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Post - <?php echo h($config['site_name']); ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><?php echo h($config['site_name']); ?></h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="add.php">New Post</a>
                <a href="admin.php">Admin</a>
            </nav>
        </header>

        <main>
            <div class="form-container">
                <h1>Crear Nuevo Post</h1>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo h($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="add.php" class="post-form">
                    <div class="form-group">
                        <label for="title">Titulo *</label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            value="<?php echo isset($_POST['title']) ? h($_POST['title']) : ''; ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="author">Author</label>
                        <input 
                            type="text" 
                            id="author" 
                            name="author" 
                            value="<?php echo isset($_POST['author']) ? h($_POST['author']) : h($config['author']); ?>"
                        >
                        <small>Deje vacío para usar el autor por defecto</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Content *</label>
                        <textarea 
                            id="content" 
                            name="content" 
                            rows="15" 
                            required
                        ><?php echo isset($_POST['content']) ? h($_POST['content']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Publicar Post</button>
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <?php echo h($config['site_name']); ?></p>
        </footer>
    </div>
</body>
</html>

