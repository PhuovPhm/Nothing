<?php
/**
 * LIUX - Helper Functions
 */

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ? AND status = 'active'");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function isAdmin() {
    $user = getCurrentUser();
    return $user && $user['role'] === 'admin';
}

function isVip() {
    $user = getCurrentUser();
    return $user && in_array($user['role'], ['admin', 'vip']);
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function generateToken($length = 64) {
    return bin2hex(random_bytes($length / 2));
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => HASH_COST]);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function sendEmail($to, $subject, $body) {
    // Using PHPMailer (will be included via Composer or manual)
    require_once __DIR__ . '/../includes/PHPMailer.php';
    require_once __DIR__ . '/../includes/SMTP.php';
    require_once __DIR__ . '/../includes/Exception.php';
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_EMAIL;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;
        
        $mail->setFrom(SMTP_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($to);
        
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed: " . $mail->ErrorInfo);
        return false;
    }
}

function uploadFile($file, $directory = 'uploads') {
    if (!isset($file['error']) || is_array($file['error'])) {
        return ['success' => false, 'message' => 'Invalid file'];
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload error'];
    }
    
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return ['success' => false, 'message' => 'File too large (max 50MB)'];
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = __DIR__ . '/../' . $directory . '/' . $filename;
    
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => false, 'message' => 'Failed to save file'];
    }
    
    return [
        'success' => true,
        'filename' => $filename,
        'path' => APP_URL . '/' . $directory . '/' . $filename
    ];
}

function getAvatarUrl($userId, $avatar = null) {
    if ($avatar) {
        return APP_URL . '/uploads/avatars/' . $avatar;
    }
    return APP_URL . '/assets/images/default-avatar.png';
}

function getCoverUrl($userId, $cover = null) {
    if ($cover) {
        return APP_URL . '/uploads/covers/' . $cover;
    }
    return APP_URL . '/assets/images/default-cover.jpg';
}

function timeAgo($timestamp) {
    $time = time() - strtotime($timestamp);
    
    if ($time < 1) {
        return 'Just now';
    } elseif ($time < 60) {
        return $time . ' seconds ago';
    } elseif ($time < 3600) {
        return floor($time / 60) . ' minutes ago';
    } elseif ($time < 86400) {
        return floor($time / 3600) . ' hours ago';
    } elseif ($time < 604800) {
        return floor($time / 86400) . ' days ago';
    } else {
        return date('M j, Y', strtotime($timestamp));
    }
}

function jsonResponse($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

function checkMaintenance($page) {
    $maintenancePages = ['under_construction'];
    if (in_array($page, $maintenancePages)) {
        return true;
    }
    return false;
}
