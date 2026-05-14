<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| our application. We just need to utilize it! We'll require it
| into the script here so that we don't have to worry about manual
| loading any of our classes later on. It feels great to relax.
|
*/

require __DIR__.'/../bootstrap/autoload.php';

// Buffering para capturar salida
ob_start();

// Error handler para debugging
set_error_handler(function($severity, $message, $file, $line) {
    // Ignorar errores de compatibilidad de tipos (Laravel 5.4 + PHP 8.2)
    if (strpos($message, 'Return type') !== false ||
        strpos($message, 'compatible with') !== false ||
        strpos($message, 'setLastErrors') !== false) {
        return true; // Ignorar este error
    }

    ob_end_clean();
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'error' => $message,
        'file' => $file,
        'line' => $line,
        'type' => 'PHP Error'
    ]);
    exit;
});

// Capturar errores fatales
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error && ($error['type'] & (E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR))) {
        ob_end_clean();
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode([
            'error' => $error['message'],
            'file' => $error['file'],
            'line' => $error['line'],
            'type' => 'Fatal Error'
        ]);
        exit;
    }
    if (ob_get_length() > 0) {
        ob_end_flush();
    }
});

// Detectar si es una request API para evitar el kernel problemático
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Remover /public/ del inicio si está presente
$request_uri = preg_replace('|^/public/api/|', '/api/', $request_uri);

if (strpos($request_uri, '/api/') === 0) {
    // Usar flujo alternativo para requests API
    header('X-Handler: api-custom');
    try {
        // Cargar .env manualmente
        $envPath = __DIR__ . '/../.env';
        $env = [];
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);
            preg_match_all('/DB_HOST=(.*)/', $envContent, $matches);
            $env['DB_HOST'] = trim($matches[1][0] ?? 'localhost');
            preg_match_all('/DB_DATABASE=(.*)/', $envContent, $matches);
            $env['DB_DATABASE'] = trim($matches[1][0] ?? '');
            preg_match_all('/DB_USERNAME=(.*)/', $envContent, $matches);
            $env['DB_USERNAME'] = trim($matches[1][0] ?? '');
            preg_match_all('/DB_PASSWORD=(.*)/', $envContent, $matches);
            $env['DB_PASSWORD'] = trim($matches[1][0] ?? '');
        }

        $app = require_once __DIR__.'/../bootstrap/app.php';
        $app->boot();

        // Registrar BD usando variables del .env
        $capsule = new \Illuminate\Database\Capsule\Manager();
        $capsule->addConnection([
            'driver' => 'mysql',
            'host' => $env['DB_HOST'] ?? 'localhost',
            'database' => $env['DB_DATABASE'] ?? '',
            'username' => $env['DB_USERNAME'] ?? '',
            'password' => $env['DB_PASSWORD'] ?? '',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => ''
        ]);
        $capsule->setAsGlobal();
        $capsule->bootEloquent();

        // Registrar Facades para DB y otros servicios
        \Illuminate\Support\Facades\Facade::setFacadeApplication($app);

        // Registrar DB en el container
        $app->bind('db', function() use ($capsule) {
            return $capsule->getDatabaseManager();
        });
        $app->singleton('db.connection', function() use ($capsule) {
            return $capsule->getConnection();
        });

        // Registrar aliases para facades
        class_alias('Illuminate\Support\Facades\DB', 'DB');

        \Illuminate\Database\Eloquent\Model::setConnectionResolver($capsule->getDatabaseManager());

        // Routing manual
        $method = $_SERVER['REQUEST_METHOD'];
        $rawBody = file_get_contents('php://input');
        $request = \Illuminate\Http\Request::create($request_uri, $method, [], [], [], [], $rawBody);

        // Router genérico para cualquier endpoint /api/*
        $apiPath = preg_replace('|^/api/|', '', $request_uri);
        $pathParts = array_filter(explode('/', $apiPath));

        if (!empty($pathParts)) {
            // Construir nombre del controlador: /usuario/login -> UserController
            $routePart = $pathParts[0];

            // Mapping de nombres de ruta a controladores
            $controllerMapping = [
                'usuario' => 'User',
                'entidades' => 'Entidades',
                'agenda' => 'Agenda',
                'menues' => 'Menues',
                'reportes' => 'Reportes',
                'compras' => 'Compras',
                'proveedores' => 'Proveedores',
                'clientes' => 'Clientes',
                'locales' => 'Locales',
                'marcas' => 'Marcas',
                'catalogos' => 'Catalogos',
                'parametros' => 'Parametros',
                'depositos' => 'Depositos',
                'listasdeprecios' => 'ListasDePrecios',
                'articulos' => 'Articulos',
                'ventas' => 'Ventas',
                'comprobante' => 'Comprobantes',
                'cleopatra' => 'Cleopatra',
            ];

            $controllerName = $controllerMapping[$routePart] ?? ucfirst($routePart);
            $controllerClass = "\\App\\Http\\Controllers\\{$controllerName}Controller";

            // Construir nombre del método: /usuario/login -> login
            $methodName = isset($pathParts[1]) ? $pathParts[1] : 'index';

            // Mapping de rutas a métodos (cuando el nombre en la URL es diferente del método)
            $methodMapping = [
                // Marcas y Catálogos
                'marcas/get' => 'listar',
                'catalogos/get' => 'listar',
                'marcas/cambiarnombre' => 'cambiarNombre',
                'catalogos/cambiarnombre' => 'cambiarNombre',

                // Locales
                'locales/cajas' => 'getCajas',
                'locales/movimientosdecajas' => 'getMovimientosDeCaja',
                'locales/ivas' => 'getIVAs',
                'locales/usocajachica' => 'usoCajaChica',
                'locales/ingresofueradesistema' => 'ingresoFueraDeSistema',
                'locales/retirodeefectivo' => 'retiroDeEfectivo',

                // Usuario
                'usuario/usuarios' => 'getEmpleados',
                'usuario/cambiarpassword' => 'cambiarPassword',
                'usuario/setlocales' => 'setLocales',
                'usuario/setmenues' => 'setMenues',
                'usuario/getmenues' => 'getmenues',

                // Agenda
                'agenda/getagendas' => 'getAgendas',
                'agenda/registraragenda' => 'registrarAgenda',
                'agenda/modificaragenda' => 'modificarAgenda',
                'agenda/geteventos' => 'getEventos',
                'agenda/registrarevento' => 'registrarEvento',
                'agenda/eliminarevento' => 'eliminarEvento',
                'agenda/habilitardeshabilitar' => 'habilitarDeshabilitar',

                // Ventas
                'ventas/ventasporarticulo' => 'getVentasDeArticulos',
                'ventas/comisiones' => 'getComisiones',
                'ventas/comisionesdetalladas' => 'getDetalleComisiones',
                'ventas/consultaporarticulo' => 'getVentasDeArticulos',
                'ventas/registrar' => 'registrarVenta',
                'ventas/devolucion' => 'registrarDevolucion',
                'ventas/resumendedia' => 'resumenDeDia',
                'ventas/resumendiario' => 'resumenDiario',
                'ventas/resumenmensual' => 'resumenMensual',
                'ventas/resumenanual' => 'resumenAnual',

                // Compras
                'compras/comprarmercaderia' => 'comprarMercaderia',

                // Clientes
                'clientes/getcomprobantes' => 'getComprobantesDeCliente',
                'clientes/getpresupuestos' => 'getPresupuestosDeCliente',
                'clientes/registrarpago' => 'registrarPago',
                'clientes/registrarnotadedebito' => 'registrarNotaDeDebito',
                'clientes/registrarnotadecredito' => 'registrarNotaDeCredito',
                'clientes/registrarpresupuesto' => 'registrarPresupuesto',

                // Proveedores
                'proveedores/getcomprobantes' => 'getComprobantesDeProveedor',
                'proveedores/registrarpago' => 'registrarPago',
                'proveedores/registrarnotadedebito' => 'registrarNotaDeDebito',
                'proveedores/registrarnotadecredito' => 'registrarNotaDeCredito',

                // Depósitos
                'depositos/recibirmercaderia' => 'recibirMercaderia',
                'depositos/transferir' => 'transferirADeposito',
                'depositos/ajustarstock' => 'ajustarStock',
                'depositos/cambiarnombre' => 'cambiarNombre',

                // Listas de Precios
                'listasdeprecios/cambiarnombre' => 'cambiarNombre',
                'listasdeprecios/cambiarprecios' => 'cambiarPrecios',

                // Artículos
                'articulos/cambiarapreciodolar' => 'cambiarAPrecioDolar',

                // Comprobantes
                'comprobante/vercomprobante' => 'get',

                // Reportes
                'reportes/ventasporarticulo' => 'getVentasDeArticulos',

                // Parámetros
                'parametros/getvalordolar' => 'getCotizacionDolar',
                'parametros/cambiarcotizaciondolar' => 'cambiarCotizacionDolar',
                'parametros/save' => 'guardar',
            ];

            $routeKey = strtolower($routePart . '/' . $methodName);
            if (isset($methodMapping[$routeKey])) {
                $methodName = $methodMapping[$routeKey];
            }

            if (class_exists($controllerClass) && method_exists($controllerClass, $methodName)) {
                try {
                    $controller = new $controllerClass();
                    $response = $controller->$methodName($request);
                } catch (Throwable $e) {
                    $response = new \Illuminate\Http\JsonResponse([
                        'error' => $e->getMessage()
                    ], 500);
                }
            } else {
                $response = new \Illuminate\Http\JsonResponse([
                    'error' => 'Route not found',
                    'debug' => [
                        'requested_controller' => $controllerClass,
                        'requested_method' => $methodName,
                        'class_exists' => class_exists($controllerClass),
                        'method_exists' => method_exists($controllerClass, $methodName)
                    ]
                ], 404);
            }
        } else {
            $response = new \Illuminate\Http\JsonResponse(['error' => 'Invalid API path'], 400);
        }

        ob_end_clean();
        http_response_code($response->getStatusCode());
        foreach ($response->headers->all() as $name => $values) {
            foreach ($values as $value) {
                header($name . ': ' . $value);
            }
        }
        echo $response->getContent();
        exit;

    } catch (Throwable $e) {
        // Ignorar errores de Carbon con setLastErrors
        if (strpos($e->getMessage(), 'setLastErrors') !== false ||
            strpos($e->getFile(), 'Carbon') !== false) {
            // Continuar sin error - este es un error de compatibilidad de versión
            $response = new \Illuminate\Http\JsonResponse(['error' => 'Internal compatibility issue'], 500);
        } else {
            ob_end_clean();
            header('Content-Type: application/json');
            http_response_code(500);

            echo json_encode([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            exit;
        }
    }
}

/*
|--------------------------------------------------------------------------
| Turn On The Lights
|--------------------------------------------------------------------------
|
| We need to illuminate PHP development, so let us turn on the lights.
| This bootstraps the framework and gets it ready for use, then it
| will load up this application so that we can run it and send
| the responses back to the browser and delight our users.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request
| through the kernel, and send the associated response back to
| the client's browser allowing them to enjoy the creative
| and wonderful application we have prepared for them.
|
*/

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
header('X-Handler: kernel-http');

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
