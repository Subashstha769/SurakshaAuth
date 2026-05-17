<?php require_once __DIR__ . '/../templates/header.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Forgot Password?</h2>
        <p>Enter your email address and we'll send you an OTP to reset your password.</p>

        <?php if (isset($data['error'])): ?>
            <div class="alert alert-danger"><?php echo $data['error']; ?></div>
        <?php endif; ?>

        <form action="<?php echo BASE_URL; ?>auth/forgot-password" method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" placeholder="Enter your registered email" required autofocus>
            </div>

            <button type="submit" class="btn btn-primary full-width">Send OTP</button>
        </form>

        <p class="auth-footer"><a href="<?php echo BASE_URL; ?>auth/login">Back to Login</a></p>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
