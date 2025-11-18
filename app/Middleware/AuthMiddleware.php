<?php
namespace App\Middleware;

class AuthMiddleware {
    public static function handle() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash'] = ['error' => 'Please login to access this page'];
            header('Location: /auth/login');
            exit;
        }
    }
}
