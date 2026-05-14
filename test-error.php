<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    echo "1. Cargando autoload...\n";
    require __DIR__ . '/vendor/autoload.php';
    echo "   OK\n\n";

    echo "2. Bootstrapeando Laravel...\n";
    $app = require_once __DIR__ . '/bootstrap/app.php';
    echo "   OK\n\n";

    echo "3. Kernel HTTP...\n";
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    echo "   OK\n\n";

    echo "4. Request de prueba...\n";
    $request = Illuminate\Http\Request::create('/api/cleopatra/versiones', 'POST');
    echo "   OK\n\n";

    echo "5. Ejecutando...\n";
    $response = $kernel->handle($request);
    echo "   Response class: " . get_class($response) . "\n";
    echo "   Status: " . ($response ? $response->getStatusCode() : "NULL") . "\n";
    if ($response) {
        echo "   Content:\n";
        $content = $response->getContent();
        echo substr($content, 0, 1000) . "\n";
    }

} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
    echo "\nStack:\n";
    echo $e->getTraceAsString();
}
?>
