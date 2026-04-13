<?php

define('DB_NAME', 'ecommerce_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_HOST', 'localhost');

define('ROOT_PATH', __DIR__ . '/../');
define('BASE_URL', 'http://localhost/project1/ecommerce/public');

define('UPLOAD_PATH', ROOT_PATH . 'public/assets/images/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);

session_start();

date_default_timezone_set('Asia/Kolkata');

define('VIEWS_PATH', ROOT_PATH . 'app/views/');
define('CONTROLLERS_PATH', ROOT_PATH . 'app/controllers/');
define('MODELS_PATH', ROOT_PATH . 'app/models/');
define('ASSETS_PATH', BASE_URL . '/assets/');

require_once ROOT_PATH . 'app/core/Database.php';
require_once ROOT_PATH . 'app/core/Session.php';
require_once ROOT_PATH . 'app/core/Validator.php';
require_once ROOT_PATH . 'app/core/Controller.php';
require_once ROOT_PATH . 'app/helpers/auth_helper.php';
require_once ROOT_PATH . 'app/helpers/cart_helper.php';
require_once ROOT_PATH . 'app/helpers/helper.php';
