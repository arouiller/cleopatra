<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre>";
echo "=== INTENTANDO CARGAR LARAVEL ===\n\n";

try {
    echo "1. Cargando autoload...\n";
    require __DIR__ . '/vendor/autoload.php';
    echo "   ✓ Autoload cargado\n\n";
    
    echo "2. Cargando bootstrap/app.php...\n";
    $app = require_once __DIR__ . '/bootstrap/app.php';
    echo "   ✓ App cargada\n\n";
    
    echo "3. Haciendo kernel HTTP...\n";
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    echo "   ✓ Kernel creado\n\n";
    
    echo "✅ LARAVEL FUNCIONA CORRECTAMENTE\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR:\n";
    echo "Mensaje: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . "\n";
    echo "Línea: " . $e->getLine() . "\n\n";
    echo "Stack Trace:\n";
    echo $e->getTraceAsString();
}

echo "</pre>";
?>