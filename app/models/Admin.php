<?php
// Admin Model Class: Handles database interactions related to the admins table.
 

require_once __DIR__ . '/../core/Database.php';

class Admin {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Finds an admin by their email address.
    public function findByEmail($email) {
        $sql = "SELECT * FROM admins WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Finds an admin by their ID.
    public function findById($id) {
        $sql = "SELECT * FROM admins WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Get all administrators from the database.
    public function getAllAdmins() {
        $sql = "SELECT id, email, created_at FROM admins ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>
