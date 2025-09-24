<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\PigeonController;
use App\Controllers\PurchaseController;

// Start session
session_start();

// Load environment variables (in production, use a proper env loader)
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            putenv(trim($line));
        }
    }
}

// Create router
$router = new Router();

// Define routes
$router->get('/', [HomeController::class, 'index']);
$router->get('/search', [HomeController::class, 'search']);

// Authentication routes
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

// Pigeon routes (web)
$router->get('/add-pigeon', [PigeonController::class, 'addForm']);
$router->post('/add-pigeon', [PigeonController::class, 'store']);

// Purchase routes
$router->get('/purchase', [PurchaseController::class, 'index']);
$router->post('/purchase', [PurchaseController::class, 'process']);

// API routes
$router->get('/api/pigeons', [PigeonController::class, 'index']);
$router->get('/api/pigeons/{id}', [PigeonController::class, 'show']);
$router->post('/api/pigeons', [PigeonController::class, 'create']);
$router->put('/api/pigeons/{id}', [PigeonController::class, 'update']);
$router->delete('/api/pigeons/{id}', [PigeonController::class, 'delete']);

// Dispatch the request
try {
    $router->dispatch();
} catch (Exception $e) {
    // Error handling
    http_response_code(500);
    if ($_ENV['APP_DEBUG'] ?? false) {
        echo '<h1>Error</h1>';
        echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    } else {
        echo '500 - Internal Server Error';
    }
}