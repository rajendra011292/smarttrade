<?php
namespace App\Middleware;

class CsrfMiddleware {
    
    public static function generateToken() {
        $sessionActive = session_status() === PHP_SESSION_ACTIVE;
        if (!$sessionActive) {
            session_start();
        }
        
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } 
        
        return $_SESSION['csrf_token'];
    }

   public static function verify() {
    $sessionActive = session_status() === PHP_SESSION_ACTIVE;
    if (!$sessionActive) {
        session_start();
    }

    // Get token from POST or header
    $token = $_POST['_token'] ?? 
             ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');

    $sessionToken = $_SESSION['csrf_token'] ?? '';

    $valid = !empty($token) && !empty($sessionToken) && 
             hash_equals($sessionToken, $token);

    if (!$valid) {
        return false;
    }

    return true;
}
}