<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suraksha Auth System</title>
    <!-- Modern Styling -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/style.css?v=<?php echo time(); ?>">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <?php
    $currentUriForRecaptcha = trim($_SERVER['REQUEST_URI'], '/');
    $needsRecaptcha = false;
    $recaptchaRoutes = ['login', 'register', 'forgot_password', 'reset_password'];
    foreach ($recaptchaRoutes as $route) {
        if (strpos($currentUriForRecaptcha, $route) !== false) {
            $needsRecaptcha = true;
            break;
        }
    }
    ?>
    <?php if ($needsRecaptcha): ?>
        <!-- Google reCAPTCHA v3 -->
        <script src="https://www.google.com/recaptcha/api.js?render=<?php echo RECAPTCHA_SITE_KEY; ?>"></script>
    <?php endif; ?>
</head>

<body>
    <?php
    // Simple home page detection
    $currentUri = trim($_SERVER['REQUEST_URI'], '/');
    $isHome = ($currentUri == 'suraksha-auth' || $currentUri == 'suraksha-auth/home' || $currentUri == 'suraksha-auth/index.php');
    ?>
    <nav class="navbar <?php echo $isHome ? 'navbar-transparent' : ''; ?>">
        <div class="container">
            <a href="<?php echo BASE_URL; ?>" class="brand">
                <i class="fas fa-leaf logo-icon"></i>SurakshaAuth
            </a>
            <ul class="nav-links" style="align-items: center;">
                <?php if (isset($_SESSION['user_id'])):
                    require_once __DIR__ . '/../../models/User.php';
                    $userObj = new User();
                    $currentUser = $userObj->findById($_SESSION['user_id']);
                    $fullName = $currentUser ? $currentUser['full_name'] : 'User';
                    ?>
                    <li style="display: flex; flex-direction: column; align-items: flex-end; margin-right: 15px;">
                        <span class="user-greeting">
                            Hello, <?php echo htmlspecialchars($fullName); ?>
                        </span>
                        <?php if ($currentUser && $currentUser['last_login_at']): ?>
                            <small style="font-size: 0.72rem; color: var(--text-muted); margin-top: -2px;">
                                Last login: <?php echo date('M j, g:i A', strtotime($currentUser['last_login_at'])); ?>
                            </small>
                        <?php endif; ?>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>auth/logout" title="Logout" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <main class="container content">