<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?>Liux</title>
    <link rel="icon" type="image/png" href="<?= APP_URL ?>/assets/images/favicon.png">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/theme.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/responsive.css">
    <?= isset($extraCSS) ? $extraCSS : '' ?>
</head>
<body class="<?= isset($_SESSION['theme']) ? $_SESSION['theme'] : 'light' ?>">
    <!-- Loading Screen -->
    <div id="loading-screen">
        <div class="loading-content">
            <img src="<?= APP_URL ?>/assets/images/logo.png" alt="Liux Logo" class="loading-logo">
            <p class="loading-text">Powered by AI</p>
        </div>
    </div>

    <?php if (isLoggedIn()): ?>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="<?= APP_URL ?>/" class="logo">
                <img src="<?= APP_URL ?>/assets/images/logo-small.png" alt="Liux">
                <span>Liux</span>
            </a>
            
            <div class="nav-search">
                <input type="text" placeholder="Tìm kiếm..." id="search-input">
                <button class="search-btn"><svg class="icon"><use href="#icon-search"></use></svg></button>
            </div>
            
            <div class="nav-actions">
                <button class="theme-toggle" id="theme-toggle" title="Đổi màu giao diện">
                    <svg class="icon icon-sun"><use href="#icon-sun"></use></svg>
                    <svg class="icon icon-moon"><use href="#icon-moon"></use></svg>
                </button>
                
                <a href="<?= APP_URL ?>/messages" class="nav-icon notifications" id="notif-btn" title="Tin nhắn">
                    <svg class="icon"><use href="#icon-message"></use></svg>
                    <span class="badge" id="message-badge" style="display:none;">0</span>
                </a>
                
                <a href="<?= APP_URL ?>/notifications" class="nav-icon" title="Thông báo">
                    <svg class="icon"><use href="#icon-bell"></use></svg>
                    <span class="badge" id="notif-badge" style="display:none;">0</span>
                </a>
                
                <div class="user-menu">
                    <img src="<?= getAvatarUrl($currentUser['id'], $currentUser['avatar']) ?>" alt="Avatar" class="user-avatar">
                    <div class="dropdown">
                        <a href="<?= APP_URL ?>/profile/<?= $currentUser['username'] ?>"><svg class="icon"><use href="#icon-user"></use></svg> Hồ sơ</a>
                        <a href="<?= APP_URL ?>/settings"><svg class="icon"><use href="#icon-settings"></use></svg> Cài đặt</a>
                        <?php if (isAdmin()): ?>
                        <a href="<?= APP_URL ?>/admin"><svg class="icon"><use href="#icon-admin"></use></svg> Admin Panel</a>
                        <?php endif; ?>
                        <a href="<?= APP_URL ?>/logout"><svg class="icon"><use href="#icon-logout"></use></svg> Đăng xuất</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Layout -->
    <div class="main-container">
        <!-- Sidebar Left -->
        <aside class="sidebar-left">
            <div class="sidebar-sticky">
                <div class="user-card">
                    <img src="<?= getCoverUrl($currentUser['id'], $currentUser['cover_photo']) ?>" alt="Cover" class="cover-photo">
                    <img src="<?= getAvatarUrl($currentUser['id'], $currentUser['avatar']) ?>" alt="Avatar" class="avatar-photo">
                    <h3><?= sanitizeInput($currentUser['full_name'] ?: $currentUser['username']) ?></h3>
                    <p class="username">@<?= $currentUser['username'] ?></p>
                </div>
                
                <nav class="side-nav">
                    <a href="<?= APP_URL ?>/" class="<?= $page === 'home' ? 'active' : '' ?>">
                        <svg class="icon"><use href="#icon-home"></use></svg> Trang chủ
                    </a>
                    <a href="<?= APP_URL ?>/friends" class="<?= $page === 'friends' ? 'active' : '' ?>">
                        <svg class="icon"><use href="#icon-friends"></use></svg> Bạn bè
                    </a>
                    <a href="<?= APP_URL ?>/messages" class="<?= $page === 'messages' ? 'active' : '' ?>">
                        <svg class="icon"><use href="#icon-message"></use></svg> Tin nhắn
                    </a>
                    <a href="<?= APP_URL ?>/notifications" class="<?= $page === 'notifications' ? 'active' : '' ?>">
                        <svg class="icon"><use href="#icon-bell"></use></svg> Thông báo
                    </a>
                    <a href="<?= APP_URL ?>/profile/<?= $currentUser['username'] ?>" class="<?= $page === 'profile' ? 'active' : '' ?>">
                        <svg class="icon"><use href="#icon-user"></use></svg> Hồ sơ
                    </a>
                    <a href="<?= APP_URL ?>/settings" class="<?= $page === 'settings' ? 'active' : '' ?>">
                        <svg class="icon"><use href="#icon-settings"></use></svg> Cài đặt
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="content">
    <?php endif; ?>
