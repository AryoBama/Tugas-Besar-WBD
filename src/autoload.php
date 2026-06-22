<?php
// Start session first before any output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Debug autoloader
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Debug path info
error_log("BASE_PATH: " . BASE_PATH);
error_log("Autoloader script location: " . __FILE__);

spl_autoload_register(function ($class) {
    // Debug class loading
    error_log("Attempting to load class: " . $class);
    
    // Only handle App namespace
    $prefix = 'App\\';
    
    // Check if the class uses the namespace prefix
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return false;
    }
    
    // Get the relative class name (remove App\)
    $relative_class = substr($class, $len);
    
    // Convert namespace to file path (lowercase the first component)
    $parts = explode('\\', $relative_class);
    $parts[0] = strtolower($parts[0]); // Convert Core -> core, Controllers -> controllers, etc.
    $path = implode('/', $parts);
    
    $file = BASE_PATH . '/src/' . $path . '.php';
    
    error_log("Looking for file: " . $file);
    
    if (file_exists($file)) {
        require $file;
        return true;
    }
    return false;
});

// Load config files
$appConfig = __DIR__ . '/config/app.php';
$dbConfig = __DIR__ . '/config/database.php';

if (file_exists($appConfig)) {
    require_once $appConfig;
    error_log("Loaded app config");
} else {
    error_log("Failed to load app config from: " . $appConfig);
}

if (file_exists($dbConfig)) {
    require_once $dbConfig;
    error_log("Loaded database config");
} else {
    error_log("Failed to load database config from: " . $dbConfig);
}