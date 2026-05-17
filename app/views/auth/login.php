<?php require_once __DIR__ . '/../templates/header.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Welcome Back</h2>
        <p>Login to your secure account.</p>

        <?php if (isset($data['error'])): ?>
            <div class="alert alert-danger"><?php echo $data['error']; ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success">Registration successful! Please login.</div>
        <?php endif; ?>

        <form action="<?php echo BASE_URL; ?>auth/login" method="POST" id="loginForm" autocomplete="off">
            <input type="hidden" name="recaptcha_token" id="recaptchaToken">
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" placeholder="Enter your email" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="password-field" placeholder="Enter your password" required>
            </div>

            <div class="form-group flex-between">
                <div class="checkbox-group">
                    <input type="checkbox" id="showPassword" class="show-password-toggle">
                    <label for="showPassword">Show Password</label>
                </div>
                <a href="<?php echo BASE_URL; ?>auth/forgot-password" class="forgot-link">Forgot Password?</a>
            </div>

            <?php if (isset($_GET['reset'])): ?>
                <div class="alert alert-success">Password reset successfully! Login now.</div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary full-width">Login</button>
        </form>

        <p class="auth-footer">Don't have an account? <a href="<?php echo BASE_URL; ?>auth/register" class="auth-footer-link">Create Account</a></p>
    </div>
</div>

<script>
    // reCAPTCHA v3 Token Generation
    grecaptcha.ready(function() {
        grecaptcha.execute('<?php echo RECAPTCHA_SITE_KEY; ?>', {action: 'login'}).then(function(token) {
            document.getElementById('recaptchaToken').value = token;
        });
    });
</script>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
