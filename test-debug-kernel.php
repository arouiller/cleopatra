<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    echo "[ERROR] $errstr in $errfile:$errline\n";
    return false;
});

try {
    echo "1. Autoload...\n";
    require __DIR__ . '/vendor/autoload.php';
    echo "   OK\n\n";

    echo "2. Bootstrap app...\n";
    $app = require_once __DIR__ . '/bootstrap/app.php';
    echo "   OK\n\n";

    echo "3. Hacer kernel...\n";
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    echo "   OK - Kernel class: " . get_class($kernel) . "\n\n";

    echo "4. Crear request para /api/cleopatra/versiones...\n";
    $request = Illuminate\Http\Request::create('/api/cleopatra/versiones', 'POST');
    echo "   OK - Request path: " . $request->getPathInfo() . "\n\n";

    echo "5. Llamando kernel->handle()...\n";
    flush();
    ob_flush();

    $response = $kernel->handle($request);

    echo "   Después de handle\n";
    echo "   Response: " . get_class($response) . "\n";
    echo "   Status: " . $response->getStatusCode() . "\n";
    echo "   Content (primeros 500 chars):\n";
    echo substr($response->getContent(), 0, 500) . "\n";

} catch (Throwable $e) {
    echo "[CATCH] " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "\n\n";
    echo "Trace:\n" . $e->getTraceAsString();
}

echo "\n\nFINAL\n";
?>
