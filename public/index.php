<?php
session_start();
require_once '../config/config.php';

// Simple Autoloader
spl_autoload_register(function ($className) {
    // Convert namespace to path
    // App\Core\Database -> ../app/Core/Database.php
    $className = str_replace('App\\', '', $className);
    $className = str_replace('\\', '/', $className);
    $file = '../app/' . $className . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Core\App;

$app = new App();
