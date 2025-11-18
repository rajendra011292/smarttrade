<?php
namespace App\Controllers;

use App\Services\AuthService;
use App\Middleware\CsrfMiddleware;
use App\Models\User;

class AuthController {
    private $authService;
    private $userModel;
    
    public function __construct() {
        $this->authService = new AuthService();
        $this->userModel = new User();
    }
    
    /**
     * Show Login Form
     */
    public function showLogin() {
        $csrf_token = CsrfMiddleware::generateToken();
        ob_start();
        include __DIR__ . '/../../views/auth/login.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/auth.php';
    }
    
    /**
     * Handle Login
     */
    public function login() {
        try {
            CsrfMiddleware::verify();
            
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            
            // Validate input
            if (empty($email) || empty($password)) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Email and password are required'
                ];
                header('Location: /auth/login');
                exit;
            }
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Please enter a valid email address'
                ];
                header('Location: /auth/login');
                exit;
            }
            
            $result = $this->authService->login($email, $password);
            
            $_SESSION['flash'] = [
                'type' => $result['success'] ? 'success' : 'error',
                'message' => $result['message']
            ];
            
            if ($result['success']) {
                // Set user session data
                $user = $this->userModel->findByEmail($email);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['name'];
                
                header('Location: /dashboard');
                exit;
            } else {
                header('Location: /auth/login');
                exit;
            }
        } catch (\Exception $e) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'An error occurred. Please try again.'
            ];
            header('Location: /auth/login');
            exit;
        }
    }
    
    /**
     * Show Register Form
     */
    public function showRegister() {
        $csrf_token = CsrfMiddleware::generateToken();
        ob_start();
        include __DIR__ . '/../../views/auth/register.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/auth.php';
    }
    
    /**
     * Handle Registration
     */
    public function register() {
        try {
            CsrfMiddleware::verify();
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $password_confirm = $_POST['password_confirm'] ?? '';
            $terms = $_POST['terms'] ?? false;
            
            // Validate input
            $errors = [];
            
            if (empty($name)) {
                $errors['name'] = 'Full name is required';
            }
            
            if (empty($email)) {
                $errors['email'] = 'Email is required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Please enter a valid email address';
            }
            
            if (empty($password)) {
                $errors['password'] = 'Password is required';
            } elseif (strlen($password) < 8) {
                $errors['password'] = 'Password must be at least 8 characters';
            }
            
            if ($password !== $password_confirm) {
                $errors['password_confirm'] = 'Passwords do not match';
            }
            
            if (!$terms) {
                $errors['terms'] = 'You must agree to the terms and conditions';
            }
            
            // Check if user exists
            if (!empty($email) && $this->userModel->findByEmail($email)) {
                $errors['email'] = 'This email is already registered';
            }
            
            if (!empty($errors)) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Please fix the following errors: ' . implode(', ', $errors)
                ];
                $_SESSION['form_errors'] = $errors;
                $_SESSION['form_data'] = [
                    'name' => $name,
                    'email' => $email
                ];
                header('Location: /auth/register');
                exit;
            }
            
            // Create user
            $result = $this->authService->register($email, $password, $name);
            
            if ($result['success']) {
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Registration successful! Please log in.'
                ];
                header('Location: /auth/login');
                exit;
            } else {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => $result['message']
                ];
                $_SESSION['form_data'] = [
                    'name' => $name,
                    'email' => $email
                ];
                header('Location: /auth/register');
                exit;
            }
        } catch (\Exception $e) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'An error occurred during registration. Please try again.'
            ];
            header('Location: /auth/register');
            exit;
        }
    }
    
    /**
     * Show Forgot Password Form
     */
    public function showForgotPassword() {
        $csrf_token = CsrfMiddleware::generateToken();
        ob_start();
        include __DIR__ . '/../../views/auth/forgot-password.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/auth.php';
    }
    
    /**
     * Handle Forgot Password Request
     */
    public function sendReset() {
        try {
            CsrfMiddleware::verify();
            
            $email = trim($_POST['email'] ?? '');
            
            // Validate email
            if (empty($email)) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Email is required'
                ];
                header('Location: /auth/forgot-password');
                exit;
            }
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Please enter a valid email address'
                ];
                header('Location: /auth/forgot-password');
                exit;
            }
            
            // Check if user exists
            $user = $this->userModel->findByEmail($email);
            
            if (!$user) {
                // Don't reveal if email exists (security best practice)
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'If an account exists with this email, you will receive a password reset link'
                ];
                header('Location: /auth/forgot-password');
                exit;
            }
            
            // Generate reset token
            $resetToken = bin2hex(random_bytes(32));
            $resetTokenExpiry = date('Y-m-d H:i:s', strtotime('+24 hours'));
            
            // Store token in database (you need to add this to users table)
            // UPDATE: Add these columns to users table:
            // - reset_token VARCHAR(255)
            // - reset_token_expires_at TIMESTAMP
            
            // For now, store in session as demo
            $_SESSION['reset_token'] = $resetToken;
            $_SESSION['reset_token_email'] = $email;
            $_SESSION['reset_token_expires'] = $resetTokenExpiry;
            
            // Send email (implement with your email service)
            // $emailService->sendPasswordReset($email, $resetToken);
            
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'If an account exists with this email, you will receive a password reset link'
            ];
            
            header('Location: /auth/forgot-password');
            exit;
        } catch (\Exception $e) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'An error occurred. Please try again.'
            ];
            header('Location: /auth/forgot-password');
            exit;
        }
    }
    
    /**
     * Show Reset Password Form
     */
    public function showResetPassword() {
        $csrf_token = CsrfMiddleware::generateToken();
        $token = $_GET['token'] ?? '';
        
        // Validate token
        if (empty($token)) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Invalid or missing reset token'
            ];
            header('Location: /auth/forgot-password');
            exit;
        }
        
        ob_start();
        include __DIR__ . '/../../views/auth/reset-password.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/auth.php';
    }
    
    /**
     * Handle Password Reset
     */
    public function resetPassword() {
        try {
            CsrfMiddleware::verify();
            
            $token = $_POST['token'] ?? '';
            $password = $_POST['password'] ?? '';
            $password_confirm = $_POST['password_confirm'] ?? '';
            
            // Validate token
            if (empty($token)) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Invalid or missing reset token'
                ];
                header('Location: /auth/forgot-password');
                exit;
            }
            
            // Verify token exists in session and is not expired
            if (!isset($_SESSION['reset_token']) || $_SESSION['reset_token'] !== $token) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Invalid or expired reset token'
                ];
                header('Location: /auth/forgot-password');
                exit;
            }
            
            // Check if token is expired
            if (strtotime($_SESSION['reset_token_expires']) < time()) {
                unset($_SESSION['reset_token']);
                unset($_SESSION['reset_token_email']);
                unset($_SESSION['reset_token_expires']);
                
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Reset token has expired. Please request a new one.'
                ];
                header('Location: /auth/forgot-password');
                exit;
            }
            
            // Validate passwords
            if (empty($password)) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Password is required'
                ];
                header('Location: /auth/reset-password?token=' . urlencode($token));
                exit;
            }
            
            if (strlen($password) < 8) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Password must be at least 8 characters'
                ];
                header('Location: /auth/reset-password?token=' . urlencode($token));
                exit;
            }
            
            if ($password !== $password_confirm) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Passwords do not match'
                ];
                header('Location: /auth/reset-password?token=' . urlencode($token));
                exit;
            }
            
            // Get email from session
            $email = $_SESSION['reset_token_email'] ?? '';
            
            if (empty($email)) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Invalid reset request'
                ];
                header('Location: /auth/forgot-password');
                exit;
            }
            
            // Update user password
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $this->userModel->updatePassword($email, $hashedPassword);
            
            // Clear reset token
            unset($_SESSION['reset_token']);
            unset($_SESSION['reset_token_email']);
            unset($_SESSION['reset_token_expires']);
            
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Password reset successful! Please log in with your new password.'
            ];
            
            header('Location: /auth/login');
            exit;
        } catch (\Exception $e) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'An error occurred. Please try again.'
            ];
            header('Location: /auth/forgot-password');
            exit;
        }
    }
    
    /**
     * Handle Logout
     */
    public function logout() {
        session_destroy();
        $_SESSION = [];
        
        // Unset all cookies
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        header('Location: /auth/login');
        exit;
    }
    
    /**
     * Show Email Verification Page
     */
    public function showVerifyEmail() {
        if (empty($_SESSION['user_id'])) {
            header('Location: /auth/login');
            exit;
        }
        
        $csrf_token = CsrfMiddleware::generateToken();
        ob_start();
        include __DIR__ . '/../../views/auth/verify-email.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/auth.php';
    }
    
    /**
     * Resend Verification Email
     */
    public function resendVerification() {
        try {
            CsrfMiddleware::verify();
            
            if (empty($_SESSION['user_id'])) {
                header('Location: /auth/login');
                exit;
            }
            
            $user = $this->userModel->findById($_SESSION['user_id']);
            
            if (!$user) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'User not found'
                ];
                header('Location: /auth/verify-email');
                exit;
            }
            
            // Generate verification token
            $verificationToken = bin2hex(random_bytes(32));
            
            // Store token in database (add to users table)
            // UPDATE: Add to users table:
            // - email_verification_token VARCHAR(255)
            
            // For now, store in session
            $_SESSION['verification_token'] = $verificationToken;
            $_SESSION['verification_token_email'] = $user['email'];
            
            // Send email (implement with your email service)
            // $emailService->sendVerificationEmail($user['email'], $verificationToken);
            
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Verification email sent! Check your inbox.'
            ];
            
            header('Location: /auth/verify-email');
            exit;
        } catch (\Exception $e) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'An error occurred. Please try again.'
            ];
            header('Location: /auth/verify-email');
            exit;
        }
    }
    
    /**
     * Verify Email Token
     */
    public function verifyEmailToken() {
        try {
            $token = $_GET['token'] ?? '';
            
            if (empty($token)) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Invalid verification link'
                ];
                header('Location: /auth/login');
                exit;
            }
            
            // Verify token
            if (!isset($_SESSION['verification_token']) || $_SESSION['verification_token'] !== $token) {
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Invalid or expired verification token'
                ];
                header('Location: /auth/login');
                exit;
            }
            
            $email = $_SESSION['verification_token_email'] ?? '';
            
            // Update user as verified
            $this->userModel->markEmailAsVerified($email);
            
            // Clear token
            unset($_SESSION['verification_token']);
            unset($_SESSION['verification_token_email']);
            
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Email verified successfully! Your account is now fully activated.'
            ];
            
            if (!empty($_SESSION['user_id'])) {
                header('Location: /dashboard');
            } else {
                header('Location: /auth/login');
            }
            exit;
        } catch (\Exception $e) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'An error occurred during verification.'
            ];
            header('Location: /auth/login');
            exit;
        }
    }
}
?>