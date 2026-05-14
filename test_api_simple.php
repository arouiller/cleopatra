<?php
header('Content-Type: application/json');

try {
    // Dentro de public/, tenemos acceso directo a index.php
    // Esto simula una request POST a /api/cleopatra/versiones
    
    $url = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . '/api/cleopatra/versiones';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo json_encode([
        'http_code' => $http_code,
        'response' => $response
    ], JSON_PRETTY_PRINT);
    
} catch (\Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>