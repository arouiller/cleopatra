<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    echo "1. Autoload...\n";
    require __DIR__ . '/vendor/autoload.php';

    echo "2. Bootstrap...\n";
    $app = require_once __DIR__ . '/bootstrap/app.php';
    $app->boot();
    echo "   OK\n\n";

    echo "3. Registrar DB con Capsule...\n";
    $capsule = new \Illuminate\Database\Capsule\Manager();
    $capsule->addConnection([
        'driver' => 'mysql',
        'host' => 'localhost',
        'database' => 'u582091346_cave',
        'username' => 'u582091346_cave',
        'password' => 'Pame1612..',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => ''
    ]);
    $capsule->setAsGlobal();
    $capsule->bootEloquent();
    echo "   OK\n\n";

    echo "4. Instanciar controlador...\n";
    $controller = new \App\Http\Controllers\CleopatraController();
    echo "   OK\n\n";

    echo "5. Crear request...\n";
    $request = \Illuminate\Http\Request::create('/api/cleopatra/versiones', 'POST');
    echo "   OK\n\n";

    echo "6. Ejecutar getVersiones()...\n";
    $response = $controller->getVersiones($request);
    echo "   OK\n\n";

    echo "7. Respuesta:\n";
    echo "   Clase: " . get_class($response) . "\n";
    echo "   Status: " . $response->getStatusCode() . "\n";
    echo "   Content:\n";
    echo $response->getContent() . "\n";

} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
    echo "\nTrace:\n" . $e->getTraceAsString();
}
?>
