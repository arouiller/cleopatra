<?php
error_reporting(0);  // Silencia advertencias
ini_set('display_errors', 0);

try {
    // Cargar autoloader
    require __DIR__ . '/vendor/autoload.php';
    
    // Cargar configuración
    $app = require_once __DIR__ . '/bootstrap/app.php';
    
    // Obtener el modelo
    $model = new \App\Model\VersionCleopatra();
    
    echo "Intentando consultar versiones...\n\n";
    
    $versiones = \App\Model\VersionCleopatra::getVersiones();
    
    echo "✅ ÉXITO!\n";
    echo "Versiones encontradas: " . count($versiones) . "\n";
    echo json_encode($versiones, JSON_PRETTY_PRINT);
    
} catch (\Throwable $e) {
    echo "❌ ERROR:\n";
    echo "Mensaje: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . "\n";
    echo "Línea: " . $e->getLine() . "\n";
}
?>