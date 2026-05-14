<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

try {
    // Debug info
    $debug = [
        'request_uri' => $_SERVER['REQUEST_URI'] ?? 'N/A',
        'request_method' => $_SERVER['REQUEST_METHOD'] ?? 'N/A',
        'script_filename' => __FILE__,
    ];

    require __DIR__ . '/../vendor/autoload.php';
    $app = require_once __DIR__ . '/../bootstrap/app.php';
    $app->boot();

    $debug['app_booted'] = true;

    // Registrar BD
    $capsule = new \Illuminate\Database\Capsule\Manager();
    $capsule->addConnection([
        'driver' => 'mysql',
        'host' => env('DB_HOST', 'localhost'),
        'database' => env('DB_DATABASE'),
        'username' => env('DB_USERNAME'),
        'password' => env('DB_PASSWORD'),
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => ''
    ]);
    $capsule->setAsGlobal();
    $capsule->bootEloquent();

    $debug['db_booted'] = true;

    // Obtener ruta
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $method = $_SERVER['REQUEST_METHOD'];

    $debug['parsed_uri'] = $uri;
    $debug['method'] = $method;

    // Procesar request
    $request = \Illuminate\Http\Request::create($uri, $method);

    $debug['request_created'] = true;

    // Routing manual simple
    if (preg_match('/^\/api\/cleopatra\/versiones$/', $uri) && $method === 'POST') {
        $controller = new \App\Http\Controllers\CleopatraController();
        $response = $controller->getVersiones($request);
        $debug['controller_executed'] = true;
    } else {
        $response = new \Illuminate\Http\JsonResponse([
            'error' => 'Route not found',
            'debug' => $debug
        ], 404);
        $debug['route_not_found'] = true;
    }

    // Enviar respuesta
    http_response_code($response->getStatusCode());
    foreach ($response->headers->all() as $name => $values) {
        foreach ($values as $value) {
            header($name . ': ' . $value);
        }
    }
    echo $response->getContent();

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'debug' => $debug ?? []
    ]);
}
?>
