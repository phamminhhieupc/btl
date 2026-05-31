<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

$dbConnection = new DatabaseConnection();
$db = $dbConnection->connect();

session_start();
define('ROOT_PATH', dirname(__DIR__));

spl_autoload_register(function ($class_name) {
    $prefix = 'App\\';
    if (str_starts_with($class_name, $prefix)) {
        $relative = substr($class_name, strlen($prefix));
    } else {
        $relative = $class_name;
    }

    $file = ROOT_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

function jsonResponse(array $payload, int $statusCode): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

$routes = [
    'dashboard' => [
        'index' => ['GET'],
    ],
    'auth' => [
        'login' => ['GET', 'POST'],
        'register' => ['GET', 'POST'],
        'forgotPassword' => ['GET', 'POST'],
        'logout' => ['POST'],
        'me' => ['GET'],
        'checkPermission' => ['GET'],
    ],
    'product' => [
        'index' => ['GET'],
        'show' => ['GET'],
        'search' => ['GET'],
        'store' => ['POST'],
        'update' => ['POST'],
        'destroy' => ['POST'],
        'create' => ['GET'],
        'edit' => ['GET'],
        'delete' => ['GET'],
    ],
    'category' => [
        'index' => ['GET'],
        'show' => ['GET'],
        'search' => ['GET'],
        'store' => ['POST'],
        'update' => ['POST'],
        'destroy' => ['POST'],
        'create' => ['GET'],
        'edit' => ['GET'],
        'delete' => ['GET'],
    ],
    'customer' => [
        'index' => ['GET'],
        'show' => ['GET'],
        'search' => ['GET'],
        'existsByEmail' => ['GET'],
        'existsByPhone' => ['GET'],
        'store' => ['POST'],
        'update' => ['POST'],
        'destroy' => ['POST'],
        'create' => ['GET'],
        'edit' => ['GET'],
        'delete' => ['GET'],
    ],
    'order' => [
        'index' => ['GET'],
        'show' => ['GET'],
        'store' => ['POST'],
        'update' => ['POST'],
        'destroy' => ['POST'],
        'create' => ['GET'],
        'edit' => ['GET'],
        'delete' => ['GET'],
    ],
    'user' => [
        'index' => ['GET'],
        'show' => ['GET'],
        'search' => ['GET'],
        'existsByUsername' => ['GET'],
        'existsByEmail' => ['GET'],
        'store' => ['POST'],
        'update' => ['POST'],
        'destroy' => ['POST'],
        'changePassword' => ['POST'],
    ],
    'role' => [
        'index' => ['GET'],
        'show' => ['GET'],
        'search' => ['GET'],
        'store' => ['POST'],
        'update' => ['POST'],
        'destroy' => ['POST'],
    ],
    'permission' => [
        'index' => ['GET'],
        'show' => ['GET'],
        'search' => ['GET'],
        'store' => ['POST'],
        'update' => ['POST'],
        'destroy' => ['POST'],
    ],
    'userRole' => [
        'index' => ['GET'],
        'assign' => ['POST'],
        'unassign' => ['POST'],
    ],
    'rolePermission' => [
        'index' => ['GET'],
        'assign' => ['POST'],
        'unassign' => ['POST'],
    ],
    'store' => [
        'index' => ['GET'],
        'show' => ['GET'],
        'cart' => ['GET', 'POST'],
        'add_to_cart' => ['POST'],
        'remove_from_cart' => ['GET'],
        'checkout' => ['GET'],
        'place_order' => ['POST'],
        'order_success' => ['GET'],
    ],
];

$controller = $_GET['controller'] ?? 'store';
$action = $_GET['action'] ?? 'index';
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if (!isset($routes[$controller])) {
    jsonResponse(['success' => false, 'message' => 'Controller not found'], 404);
    exit;
}

if (!isset($routes[$controller][$action])) {
    jsonResponse(['success' => false, 'message' => 'Action not found'], 404);
    exit;
}

$allowedMethods = $routes[$controller][$action];
if (!in_array($method, $allowedMethods, true)) {
    jsonResponse([
        'success' => false,
        'message' => 'Method not allowed',
        'errors' => ['allowed_methods' => $allowedMethods],
    ], 405);
    exit;
}

$controllerClass = 'App\\Controllers\\' . ucfirst($controller) . 'Controller';
if (!class_exists($controllerClass)) {
    jsonResponse(['success' => false, 'message' => 'Controller class not found'], 404);
    exit;
}

$controllerInstance = new $controllerClass();
if (!method_exists($controllerInstance, $action)) {
    jsonResponse(['success' => false, 'message' => 'Action handler not found'], 404);
    exit;
}

if (method_exists($controllerInstance, 'authorize') && !$controllerInstance->authorize($action)) {
    exit;
}

$reflectionMethod = new ReflectionMethod($controllerInstance, $action);
$totalParams = $reflectionMethod->getNumberOfParameters();
if ($totalParams >= 1) {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $controllerInstance->$action($id);
} else {
    $controllerInstance->$action();
}
