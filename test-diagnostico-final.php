<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PASO 1: Verificar archivos\n";
echo "vendor/autoload.php existe: " . (file_exists(__DIR__ . '/vendor/autoload.php') ? 'SÍ' : 'NO') . "\n";
echo "bootstrap/app.php existe: " . (file_exists(__DIR__ . '/bootstrap/app.php') ? 'SÍ' : 'NO') . "\n\n";

echo "PASO 2: Cargar autoload...\n";
try {
    require __DIR__ . '/vendor/autoload.php';
    echo "✓ Autoload cargado\n\n";
} catch (\Exception $e) {
    die("✗ Error en autoload: " . $e->getMessage());
}

echo "PASO 3: Cargar app.php...\n";
try {
    $app = require_once __DIR__ . '/bootstrap/app.php';
    echo "✓ App cargada\n\n";
} catch (\Exception $e) {
    die("✗ Error en app.php: " . $e->getMessage());
}

echo "PASO 4: Obtener kernel...\n";
try {
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    echo "✓ Kernel obtenido\n\n";
} catch (\Exception $e) {
    die("✗ Error en kernel: " . $e->getMessage());
}

echo "PASO 5: Crear request...\n";
try {
    $request = Illuminate\Http\Request::create(
        '/api/cleopatra/versiones',
        'POST'
    );
    echo "✓ Request creada\n\n";
} catch (\Exception $e) {
    die("✗ Error en request: " . $e->getMessage());
}

echo "PASO 6: Procesar request...\n";
try {
    $response = $kernel->handle($request);
    echo "✓ Request procesada\n";
    echo "Status: " . $response->getStatusCode() . "\n";
    echo "Content:\n" . $response->getContent() . "\n";
} catch (\Exception $e) {
    die("✗ Error procesando request: " . $e->getMessage());
}

echo "\n✓ TODO FUNCIONÓ";
?>
