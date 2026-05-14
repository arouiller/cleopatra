<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require __DIR__ . '/vendor/autoload.php';
    $app = require_once __DIR__ . '/bootstrap/app.php';

    echo "1. Registrando conexion a BD manualmente...\n";

    // Obtener el DB Manager
    $db = $app->make('db');

    echo "   OK - DB Manager obtenido\n\n";

    echo "2. Probando conexion...\n";
    $pdo = $db->connection()->getPdo();
    echo "   OK - Conexion a BD activa\n\n";

    echo "3. Consultando tabla versiones...\n";
    $versiones = \App\Model\VersionCleopatra::all();
    echo "   OK - Consulta exitosa\n\n";

    echo "4. Resultado:\n";
    echo json_encode($versiones, JSON_PRETTY_PRINT);

} catch (\Exception $e) {
    echo "ERROR:\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
} catch (\Throwable $e) {
    echo "THROWABLE:\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
?>
