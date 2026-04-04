<?php
/**
 * LIUX - Main Entry Point
 * URL Rewriting for clean URLs
 */

define('LIUX_APP', true);

// Load configuration
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Get the requested path
$request = $_SERVER['REQUEST_URI'];
$basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$request = str_replace($basePath, '', $request);
$request = trim($request, '/');

// Remove query string
$path = explode('?', $request)[0];
$path = trim($path, '/');

// Default to home if empty
if (empty($path)) {
    $path = 'home';
}

// Route mapping
$routes = [
    // Auth pages
    'login' => 'pages/auth/login.php',
    'register' => 'pages/auth/register.php',
    'verify-email' => 'pages/auth/verify-email.php',
    'forgot-password' => 'pages/auth/forgot-password.php',
    'reset-password' => 'pages/auth/reset-password.php',
    'logout' => 'pages/auth/logout.php',
    
    // User pages
    'home' => 'pages/user/dashboard.php',
    'dashboard' => 'pages/user/dashboard.php',
    'profile' => 'pages/user/profile.php',
    'settings' => 'pages/user/settings.php',
    'friends' => 'pages/user/friends.php',
    'notifications' => 'pages/user/notifications.php',
    
    // Messages
    'messages' => 'pages/messages/index.php',
    'chat' => 'pages/messages/chat.php',
    
    // Admin
    'admin' => 'pages/admin/dashboard.php',
    'admin-users' => 'pages/admin/users.php',
    'admin-posts' => 'pages/admin/posts.php',
    'admin-setup' => 'pages/admin/setup.php',
    
    // Special pages
    'banned' => 'pages/banned.php',
    'under-construction' => 'pages/under-construction.php',
];

// Check for exact match
if (isset($routes[$path])) {
    $file = __DIR__ . '/' . $routes[$path];
    if (file_exists($file)) {
        include $file;
        exit();
    }
}

// Check for profile pages (username)
if ($path === 'profile') {
    $file = __DIR__ . '/pages/user/profile.php';
    if (file_exists($file)) {
        include $file;
        exit();
    }
}

// API routes
if (strpos($path, 'api/') === 0) {
    $apiFile = __DIR__ . '/' . $path . '.php';
    if (file_exists($apiFile)) {
        include $apiFile;
        exit();
    }
}

// 404
http_response_code(404);
include __DIR__ . '/pages/under-construction.php';
