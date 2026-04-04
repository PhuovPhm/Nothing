<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?>Liux</title>
    <link rel="icon" type="image/png" href="<?= APP_URL ?>/assets/images/favicon.png">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/theme.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/auth.css">
</head>
<body class="auth-page light">
    <!-- Loading Screen -->
    <div id="loading-screen">
        <div class="loading-content">
            <img src="<?= APP_URL ?>/assets/images/logo.png" alt="Liux Logo" class="loading-logo">
            <p class="loading-text">Powered by AI</p>
        </div>
    </div>

    <div class="auth-background">
        <div class="auth-pattern"></div>
    </div>
