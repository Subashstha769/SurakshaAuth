<?php require_once __DIR__ . '/../templates/header.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Reset Your Password</h2>
        <p>Enter the verification code sent to your email and your new password.</p>

        <?php if (isset($data['error'])): ?>
            <div class="alert alert-danger"><?php echo $data['error']; ?></div>
        <?php endif; ?>

        <form action="<?php echo BASE_URL; ?>auth/reset-password" method="POST">
            <div class="form-group">
                <label for="otp">6-Digit Verification Code</label>
                <input type="text" name="otp" id="otp" placeholder="XXXXXX" maxlength="6" pattern="\d{6}" required autofocus>
            </div>

            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" name="new_password" id="password" class="password-field" placeholder="Enter new password" required>
                <!-- Include the strength meter on the reset page too -->
                <div id="password-strength-container" class="strength-meter">
                    <div id="strength-bar" class="strength-bar"></div>
                </div>
                <small id="password-feedback" class="form-text"></small>
            </div>

            <div class="form-group checkbox-group">
                <input type="checkbox" id="showPassword" class="show-password-toggle">
                <label for="showPassword">Show Password</label>
            </div>

            <button type="submit" class="btn btn-primary full-width">Reset Password</button>
        </form>

        <p class="auth-footer"><a href="<?php echo BASE_URL; ?>auth/login">Back to Login</a></p>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
