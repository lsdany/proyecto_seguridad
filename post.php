<?php
require_once 'bootstrap.php'; // VULNERABLE: Enables debug mode
require_once 'functions.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;
$post = $id ? getPost($id) : null;

if (!$post) {
    header('HTTP/1.0 404 Not Found');
    echo '<!DOCTYPE html><html><head><title>404 - Post Not Found</title></head>';
    echo '<body><h1>Post Not Found</h1><p><a href="index.php">Back to Home</a></p></body></html>';
    exit;
}

$config = getConfig();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($post['title']); ?> - <?php echo h($config['site_name']); ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><?php echo h($config['site_name']); ?></h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="add.php">Nuevo Post</a>
                <a href="admin.php">Admin</a>
            </nav>
        </header>

        <main>
            <article class="post-full">
                <h1><?php echo h($post['title']); ?></h1>
                <div class="post-meta">
                    <span class="author">By <?php echo h($post['author']); ?></span>
                    <span class="date"><?php echo formatDate($post['date']); ?></span>
                </div>
                <div class="post-content">
                    <?php echo $post['content']; ?>
                </div>
                <div class="post-footer">
                    <a href="index.php" class="back-button">← Regresar</a>
                </div>
            </article>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <?php echo h($config['site_name']); ?></p>
        </footer>
    </div>
</body>
</html>

