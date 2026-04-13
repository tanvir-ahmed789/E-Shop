<?php

require_once __DIR__ . '/../config/config.php';

require_once ROOT_PATH . 'vendor/autoload.php';

spl_autoload_register(function ($class) {
    $paths = [
        ROOT_PATH . 'app/core/',
        ROOT_PATH . 'app/models/',
        ROOT_PATH . 'app/controllers/',
        ROOT_PATH . 'app/helpers/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// DEBUG: Test if config is loaded
// echo "DB_HOST: " . DB_HOST . "\n";
// echo "BASE_URL: " . BASE_URL . "\n";
// echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "\n";

require_once ROOT_PATH . 'app/routes.php';
