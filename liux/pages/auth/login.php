<?php
/**
 * LIUX - Login Page
 */

require_once __DIR__ . '/init.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(APP_URL . '/');
}

$pageTitle = 'Đăng nhập';
$errors = [];
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = sanitizeInput($_POST['identifier'] ?? ''); // Email or username
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    if (empty($identifier) || empty($password)) {
        $errors[] = 'Vui lòng nhập đầy đủ thông tin';
    } else {
        $db = Database::getInstance()->getConnection();
        
        // Check if user exists with email or username
        $stmt = $db->prepare("SELECT * FROM users WHERE (email = ? OR username = ?) AND status != 'banned'");
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();
        
        if ($user && verifyPassword($password, $user['password_hash'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['theme'] = $user['theme'] ?? 'light';
            
            // Update last seen
            $stmt = $db->prepare("UPDATE users SET last_seen = NOW() WHERE id = ?");
            $stmt->execute([$user['id']]);
            
            // Remember me
            if ($remember) {
                $token = generateToken();
                setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/');
                $stmt = $db->prepare("UPDATE users SET verification_token = ? WHERE id = ?");
                $stmt->execute([$token, $user['id']]);
            }
            
            // Log activity
            $stmt = $db->prepare("INSERT INTO user_activity (user_id, action, ip_address) VALUES (?, 'login', ?)");
            $stmt->execute([$user['id'], $_SERVER['REMOTE_ADDR']]);
            
            // Check if email is verified
            if (!$user['email_verified']) {
                redirect(APP_URL . '/verify-email');
            }
            
            redirect(APP_URL . '/');
        } else {
            $errors[] = 'Email/username hoặc mật khẩu không đúng';
        }
    }
}

include __DIR__ . '/includes/auth-header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="<?= APP_URL ?>/assets/images/logo.png" alt="Liux">
            <h1>Liux</h1>
        </div>
        
        <h2>Đăng nhập</h2>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?= $error ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <p><?= $success ?></p>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="auth-form" id="login-form">
            <div class="form-group">
                <label for="identifier">Email hoặc tên đăng nhập</label>
                <input type="text" id="identifier" name="identifier" required 
                       value="<?= htmlspecialchars($_POST['identifier'] ?? '') ?>"
                       placeholder="Nhập email hoặc username">
            </div>
            
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" required 
                       placeholder="Nhập mật khẩu">
            </div>
            
            <div class="form-options">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember">
                    <span>Ghi nhớ đăng nhập</span>
                </label>
                <a href="<?= APP_URL ?>/forgot-password" class="forgot-link">Quên mật khẩu?</a>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
        </form>
        
        <div class="auth-footer">
            <p>Chưa có tài khoản? <a href="<?= APP_URL ?>/register">Đăng ký ngay</a></p>
        </div>
    </div>
</div>

<script>
document.getElementById('login-form').addEventListener('submit', function(e) {
    const identifier = document.getElementById('identifier').value.trim();
    const password = document.getElementById('password').value;
    
    if (!identifier || !password) {
        e.preventDefault();
        showToast('Vui lòng nhập đầy đủ thông tin', 'error');
    }
});
</script>

<?php include __DIR__ . '/includes/auth-footer.php'; ?>
