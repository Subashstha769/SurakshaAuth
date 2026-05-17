<?php

// Authentication Controller: Manages user registration, login, and MFA (OTP) logic.

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Mailer.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/ActivityLog.php';

class AuthController extends Controller
{
    private $userModel;
    private $adminModel;
    private $activityLog;

    public function __construct()
    {
        $this->userModel = new User();
        $this->adminModel = new Admin();
        $this->activityLog = new ActivityLog();
        // Ensure proper session handling
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }


    // Display the registration page.
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = trim($_POST['full_name']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $confirmPassword = $_POST['confirm_password'];
            $recaptchaToken = $_POST['recaptcha_token'];

            // Validate reCAPTCHA v3
            $data = [
                'full_name' => $fullName,
                'email' => $email
            ];

            if (!$this->verifyRecaptcha($recaptchaToken)) {
                $data['error'] = "reCAPTCHA verification failed. Please try again.";
                return $this->view('auth/register', $data);
            }

            // Performs Simple Validations
            if (empty($fullName) || empty($email) || empty($password)) {
                $data['error'] = "All fields are required.";
                return $this->view('auth/register', $data);
            }

            if ($password !== $confirmPassword) {
                $data['error'] = "Passwords do not match.";
                return $this->view('auth/register', $data);
            }

            // Password Complexity Check
            if (!$this->isPasswordStrong($password)) {
                $data['error'] = "Password must be at least 8 characters long and include an uppercase letter, a number, and a special character.";
                return $this->view('auth/register', $data);
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $data['error'] = "Invalid email format.";
                return $this->view('auth/register', $data);
            }

            // Check if user already exists
            if ($this->userModel->findByEmail($email)) {
                $data['error'] = "Email already registered.";
                return $this->view('auth/register', $data);
            }

            //  Register user (initially unverified)
            $userId = $this->userModel->register($fullName, $email, $password);
            if ($userId) {
                // Generate OTP for registration verification
                $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
                $this->userModel->setOTP($userId, $otp);

                // Send OTP via Email
                $subject = "Verify Your Account - Registration OTP";
                $body = "Hi " . htmlspecialchars($fullName) . ",<br><br>Thank you for registering. Your verification code is: <strong>$otp</strong><br>Code expires in 5 minutes.";

                if (Mailer::send($email, $subject, $body)) {
                    $_SESSION['reg_user_id'] = $userId;
                    $_SESSION['reg_pending'] = true;
                    $_SESSION['reg_otp_sent_at'] = time();
                    $this->redirect('auth/verify-registration');
                } else {
                    $data['error'] = "Account created but failed to send verification email. Please try logging in to resend.";
                    return $this->view('auth/register', $data);
                }
            } else {
                $data['error'] = "Registration failed. Please try again.";
                return $this->view('auth/register', $data);
            }
        }
        $this->view('auth/register');
    }


    // Display the login page.

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $recaptchaToken = $_POST['recaptcha_token'];

            // Check for Account Lockout
            $lockoutTime = $this->userModel->isLocked($email);
            if ($lockoutTime) {
                $remaining = $lockoutTime - time();
                $data['error'] = "Too many failed attempts. Account locked for " . $remaining . " seconds.";
                return $this->view('auth/login', $data);
            }

            //  Validate reCAPTCHA v3
            if (!$this->verifyRecaptcha($recaptchaToken)) {
                $data['error'] = "reCAPTCHA verification failed.";
                return $this->view('auth/login', $data);
            }

            //  Unified Authentication (Check Admin Table First)
            $admin = $this->adminModel->findByEmail($email);
            if ($admin && password_verify($password, $admin['password_hash'])) {
                // Admin found! Direct login without MFA
                $_SESSION['admin_id'] = $admin['id'];
                session_regenerate_id(true);

                // Log Admin Login
                $this->activityLog->log(null, $admin['id'], 'Admin Login', 'Administrator logged into the portal.');

                $this->redirect('admin/dashboard');
            }

            // Regular User Flow (Check Users Table)
            $user = $this->userModel->findByEmail($email);

            if (!$admin && !$user) {
                $data['error'] = "User does not exist.";
                return $this->view('auth/login', $data);
            }

            if ($user && password_verify($password, $user['password_hash'])) {
                //  Check if User is Verified
                if (!$user['is_verified']) {
                    // Generate New OTP for Registration Verification
                    $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
                    $this->userModel->setOTP($user['id'], $otp);

                    // Send OTP via Email
                    $subject = "Verify Your Account - Registration OTP";
                    $body = "Hi " . htmlspecialchars($user['full_name']) . ",<br><br>Please verify your email to activate your account. Your verification code is: <strong>$otp</strong><br>Code expires in 5 minutes.";

                    if (Mailer::send($user['email'], $subject, $body)) {
                        $_SESSION['reg_user_id'] = $user['id'];
                        $_SESSION['reg_pending'] = true;
                        $_SESSION['reg_otp_sent_at'] = time();
                        $this->redirect('auth/verify-registration');
                    } else {
                        $data['error'] = "Account not verified. Failed to send verification email.";
                        return $this->view('auth/login', $data);
                    }
                }

                // Generate OTP for MFA (Already verified users)
                $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
                $this->userModel->setOTP($user['id'], $otp);

                // Send OTP via Email
                $subject = "Your Multi-Factor Authentication Code";
                $body = "Hi " . htmlspecialchars($user['full_name']) . ",<br><br>Your verification code is: <strong>$otp</strong><br>Code expires in 5 minutes.";

                if (Mailer::send($user['email'], $subject, $body)) {
                    // Set session variables for pending MFA
                    $_SESSION['mfa_user_id'] = $user['id'];
                    $_SESSION['mfa_pending'] = true;
                    $_SESSION['mfa_otp_sent_at'] = time(); // Store send time for the countdown
                    $this->redirect('auth/verify-mfa');
                } else {
                    $data['error'] = "Failed to send OTP email. Contact support.";
                    return $this->view('auth/login', $data);
                }
            } else {
                // Increment failed attempts on failure
                $this->userModel->incrementFailedAttempts($email);

                $data['error'] = "Invalid email or password.";
                return $this->view('auth/login', $data);
            }
        }
        $this->view('auth/login');
    }


    // Handle the OTP verification process.

    public function verifyMFA()
    {
        if (!isset($_SESSION['mfa_pending'])) {
            $this->redirect('auth/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $otp = trim($_POST['otp']);
            $userId = $_SESSION['mfa_user_id'];

            if ($this->userModel->verifyOTP($userId, $otp)) {
                // Success! Log the user in fully.
                $_SESSION['user_id'] = $userId;
                unset($_SESSION['mfa_pending']);
                unset($_SESSION['mfa_user_id']);

                // Reset failed attempts on successful login
                $this->userModel->resetFailedAttempts($userId);

                // Update login activity (IP and Timestamp)
                $this->userModel->updateLoginActivity($userId, $_SERVER['REMOTE_ADDR']);

                // Log User Login
                $this->activityLog->log($userId, null, 'User Login', 'User successfully verified MFA and logged in.');

                // Redirect to the home page 
                $this->redirect('');
            } else {
                $data['error'] = "Invalid or expired OTP.";
                return $this->view('auth/verify-mfa', $data);
            }
        }
        $this->view('auth/verify-mfa');
    }

    // Resend the Multi-Factor Authentication Code.

    public function resendMFA()
    {
        if (!isset($_SESSION['mfa_user_id'])) {
            $this->redirect('auth/login');
        }

        $userId = $_SESSION['mfa_user_id'];

        // Find user by ID
        $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user) {
            // Generate New OTP
            $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
            $this->userModel->setOTP($userId, $otp);

            $subject = "Your New Multi-Factor Authentication Code";
            $body = "Hi " . htmlspecialchars($user['full_name']) . ",<br><br>Your new verification code is: <strong>$otp</strong><br>Code expires in 5 minutes.";

            if (Mailer::send($user['email'], $subject, $body)) {
                $_SESSION['mfa_otp_sent_at'] = time(); // Refresh the timestamp
                $this->redirect('auth/verify-mfa?resent=1');
            } else {
                $data['error'] = "Failed to resend the code. Please try again later.";
                return $this->view('auth/verify-mfa', $data);
            }
        } else {
            $this->redirect('auth/login');
        }
    }

    // Handle the registration OTP verification process.

    public function verifyRegistration()
    {
        if (!isset($_SESSION['reg_pending'])) {
            $this->redirect('auth/register');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $otp = trim($_POST['otp']);
            $userId = $_SESSION['reg_user_id'];

            if ($this->userModel->verifyOTP($userId, $otp)) {
                // Success! The user is verified (verifyOTP already sets is_verified=1)
                $this->activityLog->log($userId, null, 'Registration', 'User successfully verified email and completed registration.');

                unset($_SESSION['reg_pending']);
                unset($_SESSION['reg_user_id']);

                $this->redirect('auth/login?registered=1');
            } else {
                $data['error'] = "Invalid or expired OTP.";
                return $this->view('auth/verify-registration', $data);
            }
        }
        $this->view('auth/verify-registration');
    }

    // Resend the Registration Verification Code.

    public function resendRegistrationOTP()
    {
        if (!isset($_SESSION['reg_user_id'])) {
            $this->redirect('auth/register');
        }

        $userId = $_SESSION['reg_user_id'];
        $user = $this->userModel->findById($userId);

        if ($user) {
            // Generate New OTP
            $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
            $this->userModel->setOTP($userId, $otp);

            $subject = "Your New Registration Verification Code";
            $body = "Hi " . htmlspecialchars($user['full_name']) . ",<br><br>Your new registration verification code is: <strong>$otp</strong><br>Code expires in 5 minutes.";

            if (Mailer::send($user['email'], $subject, $body)) {
                $_SESSION['reg_otp_sent_at'] = time();
                $this->redirect('auth/verify-registration?resent=1');
            } else {
                $data['error'] = "Failed to resend the code. Please try again later.";
                return $this->view('auth/verify-registration', $data);
            }
        } else {
            $this->redirect('auth/register');
        }
    }

    //  Forgot Password flow - Email Entry

    public function forgotPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $user = $this->userModel->findByEmail($email);

            if ($user) {
                // Generate OTP for Password Reset
                $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
                $this->userModel->setOTP($user['id'], $otp);

                $subject = "Password Reset Verification Code";
                $body = "Hi " . htmlspecialchars($user['full_name']) . ",<br><br>Your password reset code is: <strong>$otp</strong><br>Code expires in 5 minutes.";

                if (Mailer::send($email, $subject, $body)) {
                    $_SESSION['reset_user_id'] = $user['id'];
                    $this->redirect('auth/reset-password');
                } else {
                    $data['error'] = "Failed to send reset email.";
                    return $this->view('auth/forgot-password', $data);
                }
            } else {
                $data['error'] = "Email address not found.";
                return $this->view('auth/forgot-password', $data);
            }
        }
        $this->view('auth/forgot-password');
    }

    //  Forgot Password flow - Reset Entry

    public function resetPassword()
    {
        if (!isset($_SESSION['reset_user_id'])) {
            $this->redirect('auth/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $otp = trim($_POST['otp']);
            $newPassword = $_POST['new_password'];
            $userId = $_SESSION['reset_user_id'];
            $user = $this->userModel->findById($userId);

            // Prevent using the same password
            if ($user && password_verify($newPassword, $user['password_hash'])) {
                $data['error'] = "New password cannot be the same as your current password.";
                return $this->view('auth/reset-password', $data);
            }

            // Password Complexity Check
            if (!$this->isPasswordStrong($newPassword)) {
                $data['error'] = "Password must be at least 8 characters long and include an uppercase letter, a number, and a special character.";
                return $this->view('auth/reset-password', $data);
            }

            // Verify OTP first (using existing verifyOTP which also clears it on success)
            if ($this->userModel->verifyOTP($userId, $otp)) {
                if ($this->userModel->updatePassword($userId, $newPassword)) {
                    // Log Password Reset
                    $this->activityLog->log($userId, null, 'Password Reset', 'User successfully reset their password via OTP.');

                    unset($_SESSION['reset_user_id']);
                    $this->redirect('auth/login?reset=1');
                } else {
                    $data['error'] = "Failed to update password. Try again.";
                    return $this->view('auth/reset-password', $data);
                }
            } else {
                $data['error'] = "Invalid or expired OTP.";
                return $this->view('auth/reset-password', $data);
            }
        }
        $this->view('auth/reset-password');
    }

    // Logs the user out.

    public function logout()
    {
        if (isset($_SESSION['user_id'])) {
            $this->activityLog->log($_SESSION['user_id'], null, 'Logout', 'User logged out.');
        } elseif (isset($_SESSION['admin_id'])) {
            $this->activityLog->log(null, $_SESSION['admin_id'], 'Logout', 'Administrator logged out.');
        }

        session_destroy();
        $this->redirect('auth/login');
    }

    // Verifies the Google reCAPTCHA v3 response token.

    private function verifyRecaptcha($token)
    {
        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $params = [
            'secret' => RECAPTCHA_SECRET_KEY,
            'response' => $token
        ];

        $options = [
            'http' => [
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($params)
            ]
        ];

        $context  = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        $response = json_decode($result);

        return $response->success && $response->score >= 0.5;
    }

    // Checks if a password meets complexity requirements.

    private function isPasswordStrong($password)
    {
        $length = strlen($password) >= 8;
        $uppercase = preg_match('@[A-Z]@', $password);
        $lowercase = preg_match('@[a-z]@', $password);
        $number    = preg_match('@[0-9]@', $password);
        $specialChars = preg_match('@[^\w]@', $password);

        return $length && $uppercase && $lowercase && $number && $specialChars;
    }
}
