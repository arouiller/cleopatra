<?php
echo "<pre>";
echo "=== DIAGNÓSTICO HOSTINGER ===\n\n";

echo "1. PHP Version: " . phpversion() . "\n";
echo "2. Current Dir: " . __DIR__ . "\n";
echo "3. CWD: " . getcwd() . "\n\n";

echo "=== ARCHIVOS CRÍTICOS ===\n";
echo "vendor/autoload.php existe: " . (file_exists(__DIR__ . '/vendor/autoload.php') ? 'SÍ' : 'NO') . "\n";
echo "bootstrap/app.php existe: " . (file_exists(__DIR__ . '/bootstrap/app.php') ? 'SÍ' : 'NO') . "\n";
echo ".env existe: " . (file_exists(__DIR__ . '/.env') ? 'SÍ' : 'NO') . "\n";

echo "\n=== PERMISOS ===\n";
echo "storage/ writable: " . (is_writable(__DIR__ . '/storage') ? 'SÍ' : 'NO') . "\n";
echo "bootstrap/cache/ writable: " . (is_writable(__DIR__ . '/bootstrap/cache') ? 'SÍ' : 'NO') . "\n";

echo "\n=== CONTENIDO .env ===\n";
$env = file_get_contents(__DIR__ . '/.env');
echo str_replace(['DB_PASSWORD=', 'APP_KEY='], ['DB_PASSWORD=***', 'APP_KEY=***'], $env);

echo "</pre>";
?>