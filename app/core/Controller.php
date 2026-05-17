<?php
// Base Controller Class:  Provides common methods for loading views and redirecting users.

class Controller {
    /**
     * Loads a view file from the app/views directory.
     * @param string $view - The name of the view file (e.g., 'auth/register')
     * @param array $data - Optional data to pass to the view.
     */
    protected function view($view, $data = []) {
        if (file_exists(__DIR__ . '/../views/' . $view . '.php')) {
            require_once __DIR__ . '/../views/' . $view . '.php';
        } else {
            die("View not found: " . $view);
        }
    }

    /**
     * Redirects the user to a specific URL.
     * @param string $path - The path relative to the BASE_URL.
     */
    protected function redirect($path) {
        header("Location: " . BASE_URL . $path);
        exit();
    }
}
?>
