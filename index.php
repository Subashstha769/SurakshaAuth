<?php
/**
 * Main Entry Point and Simple Router
 * Directs incoming URL requests to the appropriate controllers and actions.
 */

require_once __DIR__ . '/config/config.php';

// Simple URL Parsing Logic
$requestUrl = isset($_GET['url']) ? trim($_GET['url'], '/') : '';

// Routing Table
$routes = [
    ''                  => ['controller' => 'HomeController', 'action' => 'index'],
    'auth/register'     => ['controller' => 'AuthController', 'action' => 'register'],
    'auth/login'        => ['controller' => 'AuthController', 'action' => 'login'],
    'auth/verify-mfa'   => ['controller' => 'AuthController', 'action' => 'verifyMFA'],
    'auth/resend-mfa'   => ['controller' => 'AuthController', 'action' => 'resendMFA'],
    'auth/verify-registration' => ['controller' => 'AuthController', 'action' => 'verifyRegistration'],
    'auth/resend-registration-otp' => ['controller' => 'AuthController', 'action' => 'resendRegistrationOTP'],
    'auth/forgot-password' => ['controller' => 'AuthController', 'action' => 'forgotPassword'],
    'auth/reset-password' => ['controller' => 'AuthController', 'action' => 'resetPassword'],
    'auth/logout'       => ['controller' => 'AuthController', 'action' => 'logout'],

    // Admin Routes
    'admin/dashboard'   => ['controller' => 'AdminController', 'action' => 'dashboard'],
    'admin/delete-user' => ['controller' => 'AdminController', 'action' => 'deleteUser'],
    'admin/logout'      => ['controller' => 'AdminController', 'action' => 'logout']
];

// Dispatch Request
if (array_key_exists($requestUrl, $routes)) {
    $route = $routes[$requestUrl];
    $controllerName = $route['controller'];
    $action = $route['action'];

    $controllerFile = __DIR__ . '/app/controllers/' . $controllerName . '.php';
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        $controller = new $controllerName();
        $controller->$action();
    } else {
        header("HTTP/1.0 404 Not Found");
        echo "404 - Controller Not Found";
    }
} else {
    header("HTTP/1.0 404 Not Found");
    echo "404 - Page Not Found";
}
?>
