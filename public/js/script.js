/**
 * Client-Side Logic
 * Handles password strength checking and reCAPTCHA token refreshing.
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Password Strength Checker
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirm_password');
    const strengthBar = document.getElementById('strength-bar');
    const feedbackText = document.getElementById('password-feedback');

    if (passwordInput && strengthBar) {
        passwordInput.addEventListener('input', function() {
            const password = passwordInput.value;

            // Reset everything first
            strengthBar.style.width = '0%';
            strengthBar.style.backgroundColor = '';
            if (feedbackText) feedbackText.innerText = '';

            if (password === '') return;

            let strength = 0;
            if (password.length > 7) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;

            let width = '0%';
            let color = '';
            let feedback = '';

            if (strength <= 1) {
                width = '33%';
                color = '#ef4444';
                feedback = 'Weak password. Use 8+ characters, caps, and symbols.';
            } else if (strength <= 3) {
                width = '66%';
                color = '#f59e0b';
                feedback = 'Medium strength. Add special characters for better security.';
            } else {
                width = '100%';
                color = '#10b981';
                feedback = "Strong password! You're good to go.";
            }

            strengthBar.style.width = width;
            strengthBar.style.backgroundColor = color;
            if (feedbackText) feedbackText.innerText = feedback;
        });
    }

    // 2. Password Confirmation Match (Real-time)
    if (confirmInput && passwordInput) {
        function checkMatch() {
            if (confirmInput.value !== "" && confirmInput.value !== passwordInput.value) {
                confirmInput.style.borderColor = "#ef4444"; // danger color
            } else if (confirmInput.value !== "") {
                confirmInput.style.borderColor = "#10b981"; // success color
            } else {
                confirmInput.style.borderColor = "";
            }
        }
        confirmInput.addEventListener('input', checkMatch);
        passwordInput.addEventListener('input', checkMatch);
    }

    // 3. Show/Hide Password Toggle
    const toggleCheckbox = document.getElementById('showPassword');
    if (toggleCheckbox) {
        toggleCheckbox.addEventListener('change', function() {
            const type = this.checked ? 'text' : 'password';
            const passwordFields = document.querySelectorAll('.password-field');
            passwordFields.forEach(field => {
                field.type = type;
            });
        });
    }

    // 4. Alert Auto-Dismiss
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // 5. MFA OTP Resend Timer
    const resendContainer = document.querySelector('.resend-container');
    const timerText = document.querySelector('.resend-timer');
    const timerCount = document.getElementById('timer-count');
    const resendLink = document.getElementById('resend-link');

    if (resendContainer && timerCount && resendLink) {
        let timeLeft = parseInt(resendContainer.getAttribute('data-time-left')) || 60;
        
        // Function to update the UI
        const updateUI = () => {
            if (timeLeft <= 0) {
                if (timerText) timerText.style.display = 'none';
                resendLink.style.display = 'inline-block';
            } else {
                timerCount.innerText = timeLeft;
            }
        };

        // Run immediately to sync with server-side calculation
        updateUI();

        if (timeLeft > 0) {
            const timer = setInterval(() => {
                timeLeft--;
                updateUI();
                if (timeLeft <= 0) {
                    clearInterval(timer);
                }
            }, 1000);
        }
    }

});
