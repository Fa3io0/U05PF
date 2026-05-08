<?php
/**
 * Development Server Bootstrap
 * 
 * This script properly initializes Laravel for the built-in PHP development server
 * It ensures the Facade root is set before handling any requests
 */

// Get the requested URI
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// If requesting a static file, serve it directly
if ($uri !== '/' && file_exists($file = __DIR__ . '/public' . $uri)) {
    return false;
}

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Register autoloader
require_once __DIR__ . '/vendor/autoload.php';

// Create the application
$app = require_once __DIR__ . '/bootstrap/app.php';

// Bind the facade accessor BEFORE handling the request
$app->make('config')->set('app.key', env('APP_KEY'));

// Get the HTTP kernel
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Capture and handle the request
try {
    $response = $kernel->handle(
        $request = \Illuminate\Http\Request::capture()
    );
    
    $response->send();
    
    $kernel->terminate($request, $response);
} catch (\Exception $e) {
    // If all else fails, return JSON error
    header('Content-Type: application/json');
    http_response_code(500);
    
    echo json_encode([
        'error' => 'Internal Server Error',
        'message' => $e->getMessage(),
        'debug' => env('APP_DEBUG') === true ? [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ] : null
    ]);
}
