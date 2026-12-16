<?php

/**
 * Punto de Entrada Principal - Router
 *
 * Actúa como el SERVIDOR que recibe todas las peticiones HTTP del CLIENTE,
 * aplica encabezados CORS/seguridad, delega al controlador MVC y responde HTML.
 */

define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);

require_once BASE_PATH . '/config/AppHelper.php';

AppHelper::sendCorsHeaders();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

spl_autoload_register(function (string $class): void {
    $paths = [
        BASE_PATH . '/models/' . $class . '.php',
        BASE_PATH . '/controllers/' . $class . '.php',
        BASE_PATH . '/config/' . $class . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            break;
        }
    }
});

$controllerName = (string) ($_GET['controller'] ?? 'member');
$action = (string) ($_GET['action'] ?? 'index');

$controllers = [
    'member' => 'MemberController',
    'class' => 'ClassController',
    'payment' => 'PaymentController',
    'service' => 'ServiceController',
    'locker' => 'LockerController',
    'routine' => 'RoutineController',
    'diet' => 'DietController',
    'access' => 'AccessController',
    'product' => 'ProductController',
];

if (!isset($controllers[$controllerName])) {
    http_response_code(404);
    die('Controlador no encontrado');
}

$controllerClass = $controllers[$controllerName];

if (!class_exists($controllerClass)) {
    http_response_code(500);
    die('Clase del controlador no encontrada: ' . AppHelper::escape($controllerClass));
}

try {
    $controller = new $controllerClass();

    if (!method_exists($controller, $action) || strpos($action, '__') === 0) {
        http_response_code(404);
        die('Acción no encontrada: ' . AppHelper::escape($action));
    }

    $controller->$action();
} catch (Exception $e) {
    http_response_code(500);
    die('Error del servidor: ' . AppHelper::escape($e->getMessage()));
}
