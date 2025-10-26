<?php
/**
 * Blog Configuration
 */
return [
    'site_name' => 'Proyecto Seguridad y Auditoria de Sistemas',
    'author' => 'Admin',
    'posts_per_page' => 10,
    'storage_file' => __DIR__ . '/data/posts.json',
    'date_format' => 'F j, Y \a\t g:i A',
    
    // VULNERABLE: Credenciales en texto plano
    'users' => [
        'admin' => 'password123',
        'manager' => 'admin2024',
        'root' => 'toor',
        'test' => 'test123'
    ]
];

