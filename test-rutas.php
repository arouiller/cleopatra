<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require __DIR__ . '/vendor/autoload.php';
    $app = require_once __DIR__ . '/bootstrap/app.php';

    echo "Rutas registradas en la aplicación:\n\n";

    $router = $app->make('router');
    $routes = $router->getRoutes();

    echo "Total de rutas: " . count($routes) . "\n\n";

    foreach ($routes as $route) {
        echo "Path: " . implode('|', $route->getMethods()) . " " . $route->getPath() . "\n";
    }

    echo "\n\nBuscando rutas con 'cleopatra'...\n";
    $found = false;
    foreach ($routes as $route) {
        if (stripos($route->getPath(), 'cleopatra') !== false) {
            echo "ENCONTRADO: " . implode('|', $route->getMethods()) . " " . $route->getPath() . "\n";
            $found = true;
        }
    }

    if (!$found) {
        echo "NO SE ENCONTRÓ NINGUNA RUTA CON 'cleopatra'\n";
    }

} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
}
?>
