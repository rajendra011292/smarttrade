<?php
session_start();


require_once __DIR__ . '/../vendor/autoload.php';
use App\Middleware\CsrfMiddleware;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Include Router and Initialize App
require_once __DIR__ . '/../config/routes.php';

// Get request URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Route matching and controller dispatch
$router = new Router();
$router->dispatch($uri, $method);