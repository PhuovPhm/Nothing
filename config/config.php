<?php
/**
 * LIUX - Social Network Platform
 * Database Configuration
 * 
 * Email: phuopha3@gmail.com
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'liux_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// SMTP Configuration for Email
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'phuopha3@gmail.com');
define('SMTP_PASS', 'jao qnjh bdhi vien'); // App password
define('SMTP_FROM_EMAIL', 'phuopha3@gmail.com');
define('SMTP_FROM_NAME', 'LIUX Network');

// Site Configuration
define('SITE_NAME', 'LIUX');
define('SITE_URL', 'http://localhost/liux');
define('SITE_EMAIL', 'phuopha3@gmail.com');

// Upload Configuration
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 52428800); // 50MB in bytes
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4', 'avi', 'mov', 'pdf', 'doc', 'docx', 'zip', 'rar']);

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.gc_maxlifetime', 2592000); // 30 days
session_start();

// Timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/error.log');

// Create logs directory if not exists
if (!is_dir(__DIR__ . '/../logs')) {
    mkdir(__DIR__ . '/../logs', 0755, true);
}
