<?php
/**
 * LIUX - Social Network Configuration
 * Database and Application Settings
 */

// Security: Prevent direct access
if (!defined('LIUX_APP')) {
    die('Direct access not allowed');
}

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'liux_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application Settings
define('APP_NAME', 'Liux');
define('APP_URL', 'http://localhost/liux');
define('APP_VERSION', '1.0.0');

// Session Settings
define('SESSION_LIFETIME', 3600); // 1 hour
define('SESSION_NAME', 'liux_session');

// Upload Settings
define('MAX_UPLOAD_SIZE', 52428800); // 50MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4', 'avi', 'mov', 'pdf', 'doc', 'docx']);

// Email Configuration (Gmail SMTP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_EMAIL', 'huopha3@gmail.com');
define('SMTP_PASSWORD', 'jao qnjh bdhi vien');
define('SMTP_FROM_NAME', 'Liux Social Network');

// Security Keys
define('HASH_COST', 12);
define('TOKEN_LENGTH', 64);

// Pagination
define('POSTS_PER_PAGE', 10);
define('MESSAGES_PER_PAGE', 50);
define('FRIENDS_PER_PAGE', 20);

// Timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/error.log');

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}
