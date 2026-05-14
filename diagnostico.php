<?php
// Diagnóstico simple
echo "PHP Version: " . phpversion() . "<br>";
echo "Composer vendor: " . (file_exists(__DIR__ . '/vendor/autoload.php') ? 'OK' : 'FALTA') . "<br>";
echo "Storage writable: " . (is_writable(__DIR__ . '/storage') ? 'OK' : 'NO') . "<br>";
echo "Bootstrap cache writable: " . (is_writable(__DIR__ . '/bootstrap/cache') ? 'OK' : 'NO') . "<br>";

// Intenta cargar Laravel
try {
    require __DIR__ . '/vendor/autoload.php';
    $app = require_once __DIR__ . '/bootstrap/app.php';
    echo "Laravel loaded: OK<br>";
} catch (Exception $e) {
    echo "Laravel ERROR: " . $e->getMessage() . "<br>";
}
?>