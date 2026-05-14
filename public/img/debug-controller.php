<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

try {
    require __DIR__ . '/../bootstrap/autoload.php';
    $app = require_once __DIR__ . '/../bootstrap/app.php';

    $result = [
        'bootstrap_ok' => true,
        'class_exists' => class_exists('\\App\\Http\\Controllers\\UserController'),
        'file_exists' => file_exists(__DIR__ . '/../app/Http/Controllers/UserController.php')
    ];

    if (class_exists('\\App\\Http\\Controllers\\UserController')) {
        $result['methods'] = get_class_methods('\\App\\Http\\Controllers\\UserController');
    }

    echo json_encode($result, JSON_PRETTY_PRINT);

} catch (Throwable $e) {
    echo json_encode([
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
    ]);
}
?>
