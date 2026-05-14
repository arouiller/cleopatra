<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Crear una capsule para la BD
    require __DIR__ . '/vendor/autoload.php';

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

    echo "1. BD configurada correctamente\n\n";

    echo "2. Cargando controlador...\n";
    $controller = new \App\Http\Controllers\CleopatraController();
    echo "   OK\n\n";

    echo "3. Creando request...\n";
    $request = \Illuminate\Http\Request::create('/api/cleopatra/versiones', 'POST');
    echo "   OK\n\n";

    echo "4. Ejecutando controlador->getVersiones()...\n";
    $response = $controller->getVersiones($request);
    echo "   OK\n\n";

    echo "5. Respuesta:\n";
    echo "   Status: " . $response->getStatusCode() . "\n";
    echo "   Content:\n";
    echo $response->getContent();

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
} catch (\Throwable $e) {
    echo "THROWABLE: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
?>
