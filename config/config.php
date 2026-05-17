<?php
// Application Configuration File
// Contains database credentials, Google reCAPTCHA keys, and SMTP settings for Email MFA.
 

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'suraksha_auth');
define('DB_USER', 'root'); // Default XAMPP username
define('DB_PASS', '');     // Default XAMPP password (leave empty)

// Google reCAPTCHA v3 Keys
define('RECAPTCHA_SITE_KEY', '6LfGv5wsAAAAACrBd2O9w8vxzEjzXexcTibx_C9Q');
define('RECAPTCHA_SECRET_KEY', '6LfGv5wsAAAAADTvhzqcgvVHL_c5bx_5yncu1use');

// SMTP configuration for PHPMailer (MFA Email)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587); // Use 465 for SSL or 587 for TLS
define('SMTP_USER', 'subashstha769@gmail.com');
// IMPORTANT: You will need to provide your Google App Password here.
// Generate one at https://myaccount.google.com/apppasswords
define('SMTP_PASS', 'ukxhyxgrtkpdfmwa'); 
define('SMTP_FROM_EMAIL', 'subashstha769@gmail.com');
define('SMTP_FROM_NAME', 'Suraksha Auth System');

// Application URL Base
define('BASE_URL', 'http://localhost/suraksha-auth/');

// Security Settings
define('SESSION_LIFETIME', 3600); // 1 hour session lifetime
?>
