<?php require_once __DIR__ . '/../templates/header.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Create Account</h2>
        <p>Join the secure authentication platform.</p>

        <?php if (isset($data['error'])): ?>
            <div class="alert alert-danger"><?php echo $data['error']; ?></div>
        <?php endif; ?>

        <form action="<?php echo BASE_URL; ?>auth/register" method="POST" id="registerForm" autocomplete="off">
            <input type="hidden" name="recaptcha_token" id="recaptchaToken">
            
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" name="full_name" id="full_name" placeholder="Enter your full name" value="<?php echo isset($data['full_name']) ? htmlspecialchars($data['full_name']) : ''; ?>" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" placeholder="Enter your email" value="<?php echo isset($data['email']) ? htmlspecialchars($data['email']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="password-field" placeholder="Create a strong password" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="password-field" placeholder="Confirm your password" required>
            </div>

            <!-- Password Strength Meter (Repositioned) -->
            <div id="password-strength-container" class="strength-meter">
                <div id="strength-bar" class="strength-bar"></div>
            </div>
            <small id="password-feedback" class="form-text"></small>

            <div class="form-group checkbox-group">
                <input type="checkbox" id="showPassword" class="show-password-toggle">
                <label for="showPassword">Show Password</label>
            </div>

            <button type="submit" class="btn btn-primary full-width">Register</button>
        </form>

        <p class="auth-footer">Already have an account? <a href="<?php echo BASE_URL; ?>auth/login" class="auth-footer-link">Login</a></p>
    </div>
</div>

<script>
    // reCAPTCHA v3 Token Generation
    grecaptcha.ready(function() {
        grecaptcha.execute('<?php echo RECAPTCHA_SITE_KEY; ?>', {action: 'register'}).then(function(token) {
            document.getElementById('recaptchaToken').value = token;
        });
    });
</script>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
