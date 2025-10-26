<?php
require_once 'bootstrap.php'; // VULNERABLE: Enables debug mode
require_once 'functions.php';

$config = getConfig();
$posts = loadPosts();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($config['site_name']); ?></title>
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
            <?php if (isset($_GET['debug'])): ?>
                <div style="background: #fff3cd; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #ffc107;">
                    <h2>🐛 Debug Mode Enabled</h2>
                    <div style="background: #2d2d2d; color: #f8f8f2; padding: 20px; border-radius: 5px; overflow-x: auto; font-family: monospace; font-size: 0.9em;">
                        <h3>$_SERVER Variables:</h3>
                        <?php var_dump($_SERVER); ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (empty($posts)): ?>
                <div class="empty-state">
                    <p>Aún no hay posts. <a href="add.php">Crea tu primer post!</a></p>
                </div>
            <?php else: ?>
                <div class="posts-list">
                    <?php foreach ($posts as $post): ?>
                        <article class="post-card">
                            <h2><a href="post.php?id=<?php echo h($post['id']); ?>"><?php echo h($post['title']); ?></a></h2>
                            <div class="post-meta">
                                <span class="author">By <?php echo h($post['author']); ?></span>
                                <span class="date"><?php echo formatDate($post['date']); ?></span>
                            </div>
                            <div class="post-excerpt">
                                <?php echo substr($post['content'], 0, 200); ?>
                                <?php if (strlen($post['content']) > 200): ?>
                                    <a href="post.php?id=<?php echo h($post['id']); ?>" class="read-more">Read more...</a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <?php echo h($config['site_name']); ?></p>
        </footer>
    </div>
</body>
</html>

