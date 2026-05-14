<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PASO 6: Procesar request con mejor diagnostico...\n\n";

try {
    require __DIR__ . '/vendor/autoload.php';
    $app = require_once __DIR__ . '/bootstrap/app.php';

    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

    $request = Illuminate\Http\Request::create(
        '/api/cleopatra/versiones',
        'POST'
    );

    echo "Antes de kernel->handle()...\n";
    flush();

    // Intentar procesar con timeout
    set_time_limit(10);

    $response = @$kernel->handle($request);

    echo "Después de kernel->handle()...\n";
    echo "Status: " . $response->getStatusCode() . "\n";
    echo "Content-Type: " . $response->headers->get('Content-Type') . "\n";
    echo "Content Length: " . strlen($response->getContent()) . "\n";
    echo "Content:\n";
    echo $response->getContent();

} catch (\ErrorException $e) {
    echo "❌ ErrorException:\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
} catch (\Exception $e) {
    echo "❌ Exception:\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
} catch (\Throwable $e) {
    echo "❌ Throwable:\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
?>
