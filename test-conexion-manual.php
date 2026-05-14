<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require __DIR__ . '/vendor/autoload.php';
    $app = require_once __DIR__ . '/bootstrap/app.php';

    echo "1. Crear conexion PDO directa...\n";

    $pdo = new PDO(
        "mysql:host=localhost;dbname=u582091346_cave;charset=utf8mb4",
        'u582091346_cave',
        'Pame1612..',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    echo "   OK - PDO conectado\n\n";

    echo "2. Registrar conexion en Eloquent...\n";

    // Crear instancia de DatabaseManager manualmente
    $config = [
        'driver' => 'mysql',
        'host' => 'localhost',
        'database' => 'u582091346_cave',
        'username' => 'u582091346_cave',
        'password' => 'Pame1612..',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => ''
    ];

    // Usar la conexion PDO en Eloquent
    $capsule = new Illuminate\Database\Capsule\Manager();
    $capsule->addConnection($config);
    $capsule->setAsGlobal();
    $capsule->bootEloquent();

    echo "   OK - Conexion registrada en Eloquent\n\n";

    echo "3. Consultando versiones...\n";
    $versiones = \App\Model\VersionCleopatra::all();
    echo "   OK - Consulta exitosa\n\n";

    echo "4. Resultado:\n";
    echo json_encode($versiones, JSON_PRETTY_PRINT);

} catch (\PDOException $e) {
    echo "PDO ERROR:\n";
    echo "Message: " . $e->getMessage() . "\n";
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
