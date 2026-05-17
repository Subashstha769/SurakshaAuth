<?php require_once __DIR__ . '/../templates/header.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Verify Your Email</h2>
        <p>A registration verification code has been sent to your email address. Please enter it below to activate your account.</p>

        <?php if (isset($data['error'])): ?>
            <div class="alert alert-danger"><?php echo $data['error']; ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['resent'])): ?>
            <div class="alert alert-success">A new registration code has been sent!</div>
        <?php endif; ?>

        <form action="<?php echo BASE_URL; ?>auth/verify-registration" method="POST">
            <div class="form-group">
                <label for="otp">6-Digit Verification Code</label>
                <input type="text" name="otp" id="otp" placeholder="XXXXXX" maxlength="6" pattern="\d{6}" required autofocus autocomplete="off">
                
                <?php 
                    $elapsed = time() - ($_SESSION['reg_otp_sent_at'] ?? time());
                    $timeLeft = max(0, 60 - $elapsed);
                ?>
                <div class="resend-container" data-time-left="<?php echo $timeLeft; ?>">
                    <span id="timer-text">Didn't receive code?&nbsp; <span class="resend-timer">Resend in <strong id="timer-count"><?php echo $timeLeft; ?></strong>s</span></span>
                    <a href="<?php echo BASE_URL; ?>auth/resend-registration-otp" id="resend-link" class="resend-btn" <?php echo ($timeLeft > 0) ? 'style="display: none;"' : ''; ?>>Resend Code</a>
                </div>
            </div>

            <button type="submit" class="btn btn-primary full-width">Verify & Register</button>
        </form>

        <p class="auth-footer"><a href="<?php echo BASE_URL; ?>auth/register">Back to Registration</a></p>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/header.php'; ?>
<!-- Re-using the same JS logic from footer or separate file if needed, but the footer should handle the timer if it's generic enough -->
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
