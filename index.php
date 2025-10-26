<?php
require_once 'functions.php';

$config = getConfig();
$posts = loadPosts();
?>
<!DOCTYPE html>
<html lang="en">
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
                <a href="add.php">New Post</a>
            </nav>
        </header>

        <main>
            <?php if (empty($posts)): ?>
                <div class="empty-state">
                    <p>No blog posts yet. <a href="add.php">Create your first post!</a></p>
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
                                <?php echo nl2br(h(substr($post['content'], 0, 200))); ?>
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

