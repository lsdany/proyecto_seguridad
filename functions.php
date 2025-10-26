<?php
/**
 * Helper Functions
 */

/**
 * Get configuration value
 */
function getConfig() {
    static $config = null;
    if ($config === null) {
        $config = require 'config.php';
    }
    return $config;
}

/**
 * Load all blog posts
 */
function loadPosts() {
    $config = getConfig();
    $file = $config['storage_file'];
    
    if (!file_exists($file)) {
        return [];
    }
    
    $content = file_get_contents($file);
    $posts = json_decode($content, true);
    
    return is_array($posts) ? $posts : [];
}

/**
 * Save blog posts
 */
function savePosts($posts) {
    $config = getConfig();
    $file = $config['storage_file'];
    
    // Ensure directory exists
    $dir = dirname($file);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    
    file_put_contents($file, json_encode($posts, JSON_PRETTY_PRINT));
}

/**
 * Add a new blog post
 */
function addPost($title, $content, $author = null) {
    $posts = loadPosts();
    $config = getConfig();
    
    $newPost = [
        'id' => uniqid(),
        'title' => $title,
        'content' => $content,
        'author' => $author ?: $config['author'],
        'date' => date('Y-m-d H:i:s'),
        'timestamp' => time()
    ];
    
    array_unshift($posts, $newPost);
    savePosts($posts);
    
    return $newPost;
}

/**
 * Get a single post by ID
 */
function getPost($id) {
    $posts = loadPosts();
    
    foreach ($posts as $post) {
        if ($post['id'] === $id) {
            return $post;
        }
    }
    
    return null;
}

/**
 * Format date according to config
 */
function formatDate($date) {
    $config = getConfig();
    $timestamp = is_numeric($date) ? $date : strtotime($date);
    return date($config['date_format'], $timestamp);
}

/**
 * Sanitize output
 */
function h($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

