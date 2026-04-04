<?php
/**
 * LIUX - Register Page
 */

require_once __DIR__ . '/init.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(APP_URL . '/');
}

$pageTitle = 'Đăng ký';
$errors = [];
$success = '';
$formData = $_POST ?? [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $full_name = sanitizeInput($_POST['full_name'] ?? '');
    $agree_terms = isset($_POST['agree_terms']);
    
    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        $errors[] = 'Vui lòng nhập đầy đủ thông tin bắt buộc';
    }
    
    if (!validateUsername($username)) {
        $errors[] = 'Tên đăng nhập phải từ 3-30 ký tự, chỉ chứa chữ, số và dấu gạch dưới';
    }
    
    if (!validateEmail($email)) {
        $errors[] = 'Email không hợp lệ';
    }
    
    if (!validatePassword($password)) {
        $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';
    }
    
    if ($password !== $confirm_password) {
        $errors[] = 'Mật khẩu xác nhận không khớp';
    }
    
    if (!$agree_terms) {
        $errors[] = 'Bạn phải đồng ý với Điều khoản dịch vụ và Chính sách bảo mật';
    }
    
    // Check if username or email exists
    if (empty($errors)) {
        $db = Database::getInstance()->getConnection();
        
        // Check username
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $errors[] = 'Tên đăng nhập đã tồn tại';
        }
        
        // Check email
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email đã được đăng ký';
        }
    }
    
    // Create account
    if (empty($errors)) {
        try {
            $db = Database::getInstance()->getConnection();
            
            $verification_token = generateToken();
            $password_hash = hashPassword($password);
            
            $stmt = $db->prepare("
                INSERT INTO users (username, email, password_hash, full_name, verification_token, status) 
                VALUES (?, ?, ?, ?, ?, 'pending')
            ");
            
            $stmt->execute([$username, $email, $password_hash, $full_name, $verification_token]);
            $user_id = $db->lastInsertId();
            
            // Send verification email
            $verify_link = APP_URL . "/verify-email?token=" . $verification_token;
            $email_body = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                    <h2 style='color: #dc3545;'>Chào mừng đến với Liux!</h2>
                    <p>Cảm ơn bạn đã đăng ký tài khoản. Vui lòng nhấn vào nút bên dưới để xác thực email:</p>
                    <a href='{$verify_link}' style='display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #dc3545, #fd7e14); color: white; text-decoration: none; border-radius: 5px; margin: 20px 0;'>Xác thực Email</a>
                    <p>Hoặc sao chép liên kết này vào trình duyệt:</p>
                    <p style='word-break: break-all; color: #666;'>{$verify_link}</p>
                    <p>Liên kết sẽ hết hạn sau 24 giờ.</p>
                    <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
                    <p style='color: #999; font-size: 12px;'>Đây là email tự động, vui lòng không trả lời.</p>
                </div>
            ";
            
            if (sendEmail($email, 'Xác thực email - Liux', $email_body)) {
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                redirect(APP_URL . '/verify-email?pending=1');
            } else {
                // Fallback: redirect anyway but show warning
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                redirect(APP_URL . '/verify-email?pending=1&email_error=1');
            }
        } catch (Exception $e) {
            error_log("Registration error: " . $e->getMessage());
            $errors[] = 'Có lỗi xảy ra khi đăng ký. Vui lòng thử lại sau.';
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
        
        <h2>Đăng ký tài khoản</h2>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?= $error ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="auth-form" id="register-form">
            <div class="form-group">
                <label for="username">Tên đăng nhập *</label>
                <input type="text" id="username" name="username" required 
                       value="<?= htmlspecialchars($formData['username'] ?? '') ?>"
                       placeholder="3-30 ký tự, chữ, số và gạch dưới">
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required 
                       value="<?= htmlspecialchars($formData['email'] ?? '') ?>"
                       placeholder="example@email.com">
            </div>
            
            <div class="form-group">
                <label for="full_name">Họ và tên</label>
                <input type="text" id="full_name" name="full_name" 
                       value="<?= htmlspecialchars($formData['full_name'] ?? '') ?>"
                       placeholder="Nhập họ và tên của bạn">
            </div>
            
            <div class="form-group">
                <label for="password">Mật khẩu *</label>
                <input type="password" id="password" name="password" required 
                       placeholder="Ít nhất 6 ký tự">
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Xác nhận mật khẩu *</label>
                <input type="password" id="confirm_password" name="confirm_password" required 
                       placeholder="Nhập lại mật khẩu">
            </div>
            
            <div class="terms-checkbox">
                <label>
                    <input type="checkbox" name="agree_terms" required>
                    <span>Tôi đồng ý với <a href="#">Điều khoản dịch vụ</a> và <a href="#">Chính sách bảo mật</a></span>
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Đăng ký</button>
        </form>
        
        <div class="auth-footer">
            <p>Đã có tài khoản? <a href="<?= APP_URL ?>/login">Đăng nhập ngay</a></p>
        </div>
    </div>
</div>

<script>
document.getElementById('register-form').addEventListener('submit', function(e) {
    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const agreeTerms = document.querySelector('[name="agree_terms"]').checked;
    
    if (!validateUsername(username)) {
        e.preventDefault();
        showToast('Tên đăng nhập không hợp lệ', 'error');
        return;
    }
    
    if (!validateEmail(email)) {
        e.preventDefault();
        showToast('Email không hợp lệ', 'error');
        return;
    }
    
    if (!validatePassword(password)) {
        e.preventDefault();
        showToast('Mật khẩu phải có ít nhất 6 ký tự', 'error');
        return;
    }
    
    if (password !== confirmPassword) {
        e.preventDefault();
        showToast('Mật khẩu xác nhận không khớp', 'error');
        return;
    }
    
    if (!agreeTerms) {
        e.preventDefault();
        showToast('Bạn phải đồng ý với điều khoản', 'warning');
        return;
    }
});
</script>

<?php include __DIR__ . '/includes/auth-footer.php'; ?>
