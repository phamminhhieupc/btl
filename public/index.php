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

$controller = $_GET['controller'] ?? 'product';
$action = $_GET['action'] ?? 'index';

$controllerClass = 'App\\Controllers\\' . ucfirst($controller) . 'Controller';

if (class_exists($controllerClass)) {
    $controllerInstance = new $controllerClass();

    if (method_exists($controllerInstance, $action)) {
        $reflectionMethod = new ReflectionMethod($controllerInstance, $action);
        $totalParams = $reflectionMethod->getNumberOfParameters();

        if ($totalParams >= 1) {
            $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
            $controllerInstance->$action($id);
        } else {
            $controllerInstance->$action();
        }
    } else {
        http_response_code(404);
        echo 'Action khong ton tai!';
    }
} else {
    http_response_code(404);
    echo 'Controller khong ton tai!';
}
