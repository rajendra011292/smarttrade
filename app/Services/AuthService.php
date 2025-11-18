<?php
namespace App\Services;

use App\Models\User;

class AuthService {
    private $userModel;
    private $maxAttempts = 5;
    private $lockoutTime = 900; // 15 minutes
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function register($email, $password, $name) {
        if ($this->userModel->findByEmail($email)) {
            return ['success' => false, 'message' => 'Email already exists'];
        }
        
        if (strlen($password) < 8) {
            return ['success' => false, 'message' => 'Password must be at least 8 characters'];
        }
        
        $this->userModel->create($email, $password, $name);
        return ['success' => true, 'message' => 'Registration successful'];
    }
    
    public function login($email, $password) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $key = "login_attempts_{$email}_{$ip}";
        $attempts = $_SESSION[$key] ?? 0;
        
        if ($attempts >= $this->maxAttempts) {
            return ['success' => false, 'message' => 'Too many login attempts. Try again later'];
        }
        
        $user = $this->userModel->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION[$key] = $attempts + 1;
            return ['success' => false, 'message' => 'Invalid credentials'];
        }
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION[$key] = 0;
        
        return ['success' => true, 'message' => 'Login successful'];
    }
    
    public function logout() {
        session_destroy();
        return true;
    }
}