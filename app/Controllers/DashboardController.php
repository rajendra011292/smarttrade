<?php
namespace App\Controllers;

use App\Middleware\AuthMiddleware;

class DashboardController {
    
    public function __construct() {
        AuthMiddleware::handle();
    }
    
    /**
     * Show Dashboard
     */
    public function index() {
        $user_name = $_SESSION['user_name'] ?? 'User';
        $user_email = $_SESSION['user_email'] ?? '';
        
        // Get statistics (implement these services later)
        $stats = [
            'total_plans' => 0,
            'active_positions' => 0,
            'total_trades' => 0,
            'win_rate' => 0,
            'monthly_profit' => 0,
            'average_rr' => 0
        ];
        
        // Get recent plans
        $recent_plans = [];
        
        // Get recent trades
        $recent_trades = [];
        
        $content = file_get_contents(__DIR__ . '/../../views/dashboard/index.php');
        include __DIR__ . '/../../views/layouts/main.php';
    }
}
?>