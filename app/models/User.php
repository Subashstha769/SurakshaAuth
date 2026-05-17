<?php
// User Model Class: Handles database interactions related to the users table.
 

require_once __DIR__ . '/../core/Database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Create a new user with bcrypt password hashing.
     
    public function register($fullName, $email, $password) {
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        
        $sql = "INSERT INTO users (full_name, email, password_hash) VALUES (:full_name, :email, :password_hash)";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':full_name', $fullName);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password_hash', $passwordHash);
            if ($stmt->execute()) {
                return $this->db->lastInsertId();
            }
            return false;
        } catch (PDOException $e) {
            error_log("Registration Error: " . $e->getMessage());
            return false;
        }
    }

    // Find user by email
    
    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Check if account is locked
     
    public function isLocked($email) {
        $sql = "SELECT lockout_until FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user && $user['lockout_until']) {
            $lockoutUntil = strtotime($user['lockout_until']);
            if ($lockoutUntil > time()) {
                return $lockoutUntil; // Return the timestamp of when it unlocks
            }
        }
        return false;
    }

    //  Increment failed login attempts and lock if threshold reached
     
    public function incrementFailedAttempts($email) {
        $user = $this->findByEmail($email);
        if (!$user) return false;

        $attempts = $user['failed_login_attempts'] + 1;
        $lockoutUntil = null;

        if ($attempts >= 5) {
            // Lock for 30 seconds for prototype
            $lockoutUntil = date('Y-m-d H:i:s', strtotime('+30 seconds'));
        }

        $sql = "UPDATE users SET failed_login_attempts = :attempts, lockout_until = :lockout_until WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':attempts', $attempts);
        $stmt->bindParam(':lockout_until', $lockoutUntil);
        $stmt->bindParam(':id', $user['id']);
        return $stmt->execute();
    }

    // Reset failed attempts after successful login
    
    public function resetFailedAttempts($userId) {
        $sql = "UPDATE users SET failed_login_attempts = 0, lockout_until = NULL WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $userId);
        return $stmt->execute();
    }

    // Find user by id
    
    public function findById($id) {
        $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Set/Update OTP for Multi-Factor Authentication.
     
    public function setOTP($userId, $otp) {
        // OTP expires in 5 minutes
        $expiry = date('Y-m-d H:i:s', strtotime('+5 minutes'));
        $sql = "UPDATE users SET otp_code = :otp_code, otp_expiry = :otp_expiry WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':otp_code', $otp);
        $stmt->bindParam(':otp_expiry', $expiry);
        $stmt->bindParam(':id', $userId);
        return $stmt->execute();
    }

    // Verify the single-use OTP.
     
    public function verifyOTP($userId, $otp) {
        $sql = "SELECT * FROM users WHERE id = :id AND otp_code = :otp LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $userId);
        $stmt->bindParam(':otp', $otp);
        $stmt->execute();
        
        $user = $stmt->fetch();
        if ($user) {
            // Check expiry in PHP to avoid DB timezone issues
            if (strtotime($user['otp_expiry']) > time()) {
                // Once verified, mark user as verified and clear OTP
                $this->clearOTP($userId);
                return true;
            }
        }
        return false;
    }

    // Clear the OTP after successful verification.
     
    public function clearOTP($userId) {
        $sql = "UPDATE users SET otp_code = NULL, otp_expiry = NULL, is_verified = 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $userId);
        return $stmt->execute();
    }

    // Update user password.
     
    public function updatePassword($userId, $newPassword) {
        $passwordHash = password_hash($newPassword, PASSWORD_BCRYPT);
        $sql = "UPDATE users SET password_hash = :password_hash WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':password_hash', $passwordHash);
        $stmt->bindParam(':id', $userId);
        return $stmt->execute();
    }

    // Update user login activity (timestamp and IP)
     
    public function updateLoginActivity($userId, $ip) {
        $sql = "UPDATE users SET last_login_at = NOW(), last_login_ip = :ip WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':ip', $ip);
        $stmt->bindParam(':id', $userId);
        return $stmt->execute();
    }

    // Get all registered users ordered by registration date.
     
    public function getAllUsers() {
        $sql = "SELECT id, full_name, email, last_login_at, last_login_ip, created_at FROM users ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Get paginated users for admin dashboard.
     
    public function getUsersPaginated($limit, $offset) {
        $sql = "SELECT id, full_name, email, last_login_at, last_login_ip, created_at 
                FROM users 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Count the total number of registered users.
     
    public function countUsers() {
        $sql = "SELECT COUNT(*) as total FROM users";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] : 0;
    }

    // Delete a specific user by ID.
     
    public function deleteUser($userId) {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $userId);
        return $stmt->execute();
    }
}
?>
