<?php
// Debug session
session_start();

// Log session info
error_log('Session started. ID: ' . session_id());

// Ensure session is writable
if (!is_writable(session_save_path())) {
    error_log('Session path is not writable: ' . session_save_path());
}

// Log session data
if (!empty($_SESSION)) {
    error_log('Session data: ' . print_r($_SESSION, true));
} else {
    error_log('No session data found');
}

require_once __DIR__ . '/../vendor/autoload.php';
use App\Middleware\CsrfMiddleware;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Include Router and Initialize App
require_once __DIR__ . '/../config/Router.php';

// Get request URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Handle method spoofing for PUT/DELETE/PATCH
if ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper($_POST['_method']);
}

// Route matching and controller dispatch
$router = new Router();
$router->dispatch($uri, $method);