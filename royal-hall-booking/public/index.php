<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/models/Database.php';

// Buat koneksi PDO (gunakan Database singleton kamu)
$pdo = Database::getInstance();

// Get controller and action from URL
$controller = $_GET['c'] ?? 'dashboard';
$action = $_GET['a'] ?? 'index';

// Route mapping
$routes = [
    'auth' => 'AuthController',
    'dashboard' => 'DashboardController',
    'room' => 'RoomController',
    'booking' => 'BookingController',
    'facility' => 'FacilityController'
];

// Validasi controller
if (!array_key_exists($controller, $routes)) {
    $controller = 'dashboard';
}

$controllerClass = $routes[$controller];

try {
    // Pastikan file controllernya ada
    $controllerFile = __DIR__ . '/../app/controllers/' . $controllerClass . '.php';
    if (!file_exists($controllerFile)) {
        throw new Exception("Controller file for $controllerClass not found");
    }

    require_once $controllerFile;

    // ✅ Instansiasi controller dengan koneksi PDO
    $controllerInstance = new $controllerClass($pdo);

    // Jalankan action
    if (method_exists($controllerInstance, $action)) {
        $controllerInstance->$action();
    } else {
        throw new Exception("Action $action not found in $controllerClass");
    }

} catch (Exception $e) {
    // Error handling
    http_response_code(500);
    echo "<h1>Royal Error</h1>";
    echo "<p>Something went wrong in the kingdom: " . htmlspecialchars($e->getMessage()) . "</p>";

    if (defined('APP_DEBUG') && APP_DEBUG) {
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    }
}
