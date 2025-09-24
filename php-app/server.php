<?php
/**
 * PHP built-in development server router
 * Run with: php -S localhost:8000 -t public server.php
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Serve static files directly from public directory
if ($uri !== '/' && file_exists(__DIR__ . '/public' . $uri)) {
    return false;
}

// All other requests go to index.php
require_once __DIR__ . '/public/index.php';