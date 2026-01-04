<?php
// Configuration file for SIWES E-Logbook System
// Define constants and settings here

define('SITE_NAME', 'SIWES E-Logbook');
define('BASE_URL', 'http://localhost/e-log/');

// Database settings (can be overridden in database.php)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'siwes_logbook');

// Other configurations
define('UPLOAD_DIR', 'public/assets/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Include database configuration
require_once 'database.php';
