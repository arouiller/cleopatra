<?php
header('Content-Type: application/json');

try {
    // Cargar Laravel manualmente desde raíz
    $projectRoot = __DIR__;

    require $projectRoot . '/vendor/autoload.php';
    $app = require_once $projectRoot . '/bootstrap/app.php';

    // Crear una request simulada
    $request = Illuminate\Http\Request::create(
        '/api/cleopatra/versiones',
        'POST',
        [],
        [],
        [],
        ['HTTP_ACCEPT' => 'application/json', 'HTTP_HOST' => $_SERVER['HTTP_HOST']]
    );

    // Procesar la request
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    $response = $kernel->handle($request);

    echo json_encode([
        'status' => 'success',
        'http_code' => $response->getStatusCode(),
        'content' => $response->getContent()
    ], JSON_PRETTY_PRINT);

} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => explode("\n", $e->getTraceAsString())
    ], JSON_PRETTY_PRINT);
}
?>
