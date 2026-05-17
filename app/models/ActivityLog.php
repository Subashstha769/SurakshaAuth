<?php
// ActivityLog Model Class
//Handles database interactions related to the activity_logs table.
 

require_once __DIR__ . '/../core/Database.php';

class ActivityLog {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Records a new activity log entry.
    
    public function log($userId, $adminId, $action, $description) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $sql = "INSERT INTO activity_logs (user_id, admin_id, action, description, ip_address) 
                VALUES (:user_id, :admin_id, :action, :description, :ip)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':admin_id', $adminId);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':ip', $ip);
        return $stmt->execute();
    }

    // Retrieves all activity logs with user and admin information.
     
    public function getAll() {
        $sql = "SELECT al.*, u.full_name as user_name, a.email as admin_email 
                FROM activity_logs al
                LEFT JOIN users u ON al.user_id = u.id
                LEFT JOIN admins a ON al.admin_id = a.id
                ORDER BY al.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Get paginated activity logs for admin dashboard.
    
    public function getLogsPaginated($limit, $offset) {
        $sql = "SELECT al.*, u.full_name as user_name, a.email as admin_email 
                FROM activity_logs al
                LEFT JOIN users u ON al.user_id = u.id
                LEFT JOIN admins a ON al.admin_id = a.id
                ORDER BY al.created_at DESC 
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Count the total number of activity logs.
    
    public function countLogs() {
        $sql = "SELECT COUNT(*) as total FROM activity_logs";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] : 0;
    }
}
?>
