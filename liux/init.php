<?php
/**
 * LIUX - Main Application Bootstrap
 */

define('LIUX_APP', true);

// Load configuration
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Check if database is initialized
function checkDatabaseInstalled() {
    try {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SHOW TABLES LIKE 'users'");
        return $stmt->rowCount() > 0;
    } catch (Exception $e) {
        return false;
    }
}

// Auto-install database if not exists
if (!checkDatabaseInstalled()) {
    $sql = file_get_contents(__DIR__ . '/database/schema.sql');
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    try {
        $db = Database::getInstance()->getConnection();
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $db->exec($statement);
            }
        }
    } catch (Exception $e) {
        // Silent fail, will be handled by install page
    }
}

// Get current page
$page = isset($_GET['page']) ? sanitizeInput($_GET['page']) : 'home';

// Authentication check for protected pages
$publicPages = ['login', 'register', 'verify-email', 'forgot-password', 'reset-password', 'under-construction'];
if (!isLoggedIn() && !in_array($page, $publicPages)) {
    redirect(APP_URL . '/login');
}

// Check if user email is verified
if (isLoggedIn() && !$publicPages) {
    $user = getCurrentUser();
    if ($user && !$user['email_verified'] && !in_array($page, ['verify-email', 'logout'])) {
        redirect(APP_URL . '/verify-email');
    }
    
    // Check if user is banned
    if ($user && $user['status'] === 'banned') {
        redirect(APP_URL . '/banned');
    }
}

// Update last seen
if (isLoggedIn()) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("UPDATE users SET last_seen = NOW() WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
}
