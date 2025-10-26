<?php
/**
 * Bootstrap / Initialization File
 * VULNERABLE: Error disclosure and debug information exposure
 */

// VULNERABLE: Display all errors on screen
// NEVER enable this in production!
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
ini_set('html_errors', 1);

// VULNERABLE: Don't log errors to files
// Errors are shown to users instead
ini_set('log_errors', 0);

// VULNERABLE: Expose all environment variables
// This makes $_SERVER visible for debugging
if (!defined('DEBUG_MODE')) {
    define('DEBUG_MODE', true);
}

// VULNERABLE: Show PHP configuration
if (defined('DEBUG_MODE') && DEBUG_MODE === true) {
    // Expose all important server information
    if (isset($_GET['debug']) || isset($_GET['phpinfo'])) {
        phpinfo();
        die();
    }
    
    if (isset($_GET['vars'])) {
        echo '<h2>DEBUG: Server Variables</h2>';
        echo '<pre style="background: #f5f5f5; padding: 20px; overflow: auto;">';
        var_dump($_SERVER);
        echo '</pre>';
        die();
    }
}

