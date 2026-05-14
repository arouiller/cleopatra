<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre>";
try {
    require __DIR__ . '/vendor/autoload.php';
    $app = require_once __DIR__ . '/bootstrap/app.php';
    
    // Obtener el kernel HTTP y procesar una request simulada
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    
    // Crear una request simulada para el endpoint
    $request = Illuminate\Http\Request::create(
        '/api/cleopatra/versiones',
        'POST',
        [],
        [],
        [],
        ['HTTP_ACCEPT' => 'application/json']
    );
    
    echo "1. Procesando request a /api/cleopatra/versiones...\n\n";
    
    $response = $kernel->handle($request);
    
    echo "2. Status Code: " . $response->getStatusCode() . "\n";
    echo "3. Response:\n";
    echo $response->getContent();
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . "\n";  
    echo "Línea: " . $e->getLine() . "\n\n";
    echo "Trace completo:\n";
    echo $e->getTraceAsString();
}
echo "</pre>";
?>