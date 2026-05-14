<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require __DIR__ . '/vendor/autoload.php';
    $app = require_once __DIR__ . '/bootstrap/app.php';

    echo "1. Cargando controlador...\n";
    $controller = new \App\Http\Controllers\CleopatraController();
    echo "   ✓ Controlador cargado\n\n";

    echo "2. Creando request...\n";
    $request = Illuminate\Http\Request::create('/api/cleopatra/versiones', 'POST');
    echo "   ✓ Request creada\n\n";

    echo "3. Ejecutando controlador->getVersiones()...\n";
    $result = $controller->getVersiones($request);
    echo "   ✓ Controlador ejecutado\n\n";

    echo "4. Resultado:\n";
    if (is_object($result)) {
        echo "   Tipo: " . get_class($result) . "\n";
        echo "   Content: " . $result->getContent() . "\n";
    } else {
        echo "   Resultado: " . print_r($result, true) . "\n";
    }

} catch (\Exception $e) {
    echo "❌ ERROR:\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
} catch (\Throwable $e) {
    echo "❌ THROWABLE:\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
?>
