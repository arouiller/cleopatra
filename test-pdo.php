<?php
header('Content-Type: application/json');

$host = 'localhost';  // Intenta localhost primero
$db = 'u582091346_cave2';
$user = 'u582091346_cave2';
$pass = 'Irina2018..';

echo json_encode([
    'test' => 'Conectando a BD con PDO...',
    'host' => $host,
    'db' => $db,
    'user' => $user
], JSON_PRETTY_PRINT) . "\n\n";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    echo json_encode(['status' => 'ÉXITO', 'message' => 'BD conectada correctamente'], JSON_PRETTY_PRINT);
    
    // Intenta consultar
    $result = $pdo->query("SELECT 1");
    echo "\nConsulta simple: OK\n";
    
} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'ERROR',
        'message' => $e->getMessage(),
        'code' => $e->getCode()
    ], JSON_PRETTY_PRINT);
}
?>
