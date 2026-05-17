<?php
//  Admin Controller: Manages administrative login and dashboard access.
  
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/ActivityLog.php';

class AdminController extends Controller {
    private $adminModel;
    private $userModel;
    private $activityLog;

    public function __construct() {
        $this->adminModel = new Admin();
        $this->userModel = new User();
        $this->activityLog = new ActivityLog();
        // Ensure proper session handling
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    
    // Display the administrative dashboard.
   
    public function dashboard() {
        // Ensure only authenticated admins can access
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('auth/login');
        }

        $admin = $this->adminModel->findById($_SESSION['admin_id']);
        $data['admin'] = $admin;
        
        // Handle Sidebar Sections
        $section = $_GET['section'] ?? 'users';
        $data['section'] = $section;

        // Pagination Logic
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $limit = 10; // Records per page
        $offset = ($page - 1) * $limit;
        $data['currentPage'] = $page;

        if ($section === 'activity') {
            $totalLogs = $this->activityLog->countLogs();
            $data['totalPages'] = ceil($totalLogs / $limit);
            $data['logs'] = $this->activityLog->getLogsPaginated($limit, $offset);
        } else {
            // Default to users
            $totalUsers = $this->userModel->countUsers();
            $data['totalPages'] = ceil($totalUsers / $limit);
            $data['users'] = $this->userModel->getUsersPaginated($limit, $offset);
            $data['admins'] = $this->adminModel->getAllAdmins();
        }
        
        $this->view('admin/dashboard', $data);
    }

    
    // Delete a user by ID.
     
    public function deleteUser() {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('auth/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_POST['user_id'];
            $targetUser = $this->userModel->findById($userId);
            
            if ($this->userModel->deleteUser($userId)) {
                // Log the deletion
                $adminId = $_SESSION['admin_id'];
                $desc = "Admin deleted account: " . ($targetUser['full_name'] ?? 'Unknown') . " (" . ($targetUser['email'] ?? 'ID: '.$userId) . ")";
                $this->activityLog->log(null, $adminId, 'User Deletion', $desc);

                $this->redirect('admin/dashboard?deleted=1');
            } else {
                $this->redirect('admin/dashboard?error=1');
            }
        }
        $this->redirect('admin/dashboard');
    }

    // Logs the admin out.
    public function logout() {
        if (isset($_SESSION['admin_id'])) {
            $this->activityLog->log(null, $_SESSION['admin_id'], 'Logout', 'Administrator logged out.');
        }
        unset($_SESSION['admin_id']);
        $this->redirect('auth/login');
    }
}
?>
