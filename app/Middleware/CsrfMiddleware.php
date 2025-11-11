<?php
namespace App\Middleware;

class CsrfMiddleware {
    public static function generateToken() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verify() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // Accept common token locations: form fields and header
        $token = $_POST['_token']
            ?? $_POST['csrf_token']
            ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');

        $sessionToken = $_SESSION['csrf_token'] ?? '';

        // Use constant-time comparison when both are non-empty
        $valid = (!empty($token) && !empty($sessionToken))
            ? hash_equals($sessionToken, $token)
            : false;

        if (!$valid) {
            die('CSRF token validation failed !');
        }
    }
}