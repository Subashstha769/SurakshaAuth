<?php
// Home Controller: Manages the landing page and dashboard views.
 

require_once __DIR__ . '/../core/Controller.php';

class HomeController extends Controller {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Default landing page for non-authenticated users.
     
    public function index() {
        $this->view('home/index');
    }
}
?>
