<?php
/**
 * Front Controller - Entry point for all requests
 * จุดเริ่มต้นสำหรับทุก request
 */

// Error reporting (ปิดใน production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base path
define('BASE_PATH', __DIR__);
define('BASE_URL', '/backoffice/');

// Start session
session_start();

// Autoload classes
spl_autoload_register(function ($class) {
    $paths = [
        BASE_PATH . '/core/',
        BASE_PATH . '/controllers/',
        BASE_PATH . '/models/',
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Load configuration
require_once BASE_PATH . '/config/database.php';

// Load routes
require_once BASE_PATH . '/route.php';

// Initialize and run the application
$app = new App();
$app->run();
