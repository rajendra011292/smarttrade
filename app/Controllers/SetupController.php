<?php

namespace App\Controllers;

use App\Services\SetupService;
use App\Models\Setup;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;

class SetupController
{
    private $setupService;
    private $setupModel;
    
    public function __construct() {
        AuthMiddleware::handle();
        $this->setupService = new SetupService();
        $this->setupModel = new Setup();
    }
    
    public function index() {
        $user_id = $_SESSION['user_id'] ?? null;
        $csrf_token = CsrfMiddleware::generateToken();
        
        // Get filter parameters
        $filters = [
            'timeframe' => $_GET['timeframe'] ?? null,
            'chart_pattern' => $_GET['chart_pattern'] ?? null,
            'search' => $_GET['search'] ?? null
        ];
        
        // Get sort parameters
        $sort = $_GET['sort'] ?? 'created_at';
        $order = strtoupper($_GET['order'] ?? 'DESC');
        
        // Validate sort field
        $allowedSortFields = ['name', 'created_at', 'primary_timeframe'];
        $sort = in_array($sort, $allowedSortFields) ? $sort : 'created_at';
        $order = in_array($order, ['ASC', 'DESC']) ? $order : 'DESC';
        
        // Get pagination parameters
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10; // Items per page
        
        // Get filtered and sorted setups
        $result = $this->setupModel->getAll([
            'filters' => $filters,
            'sort' => $sort,
            'order' => $order,
            'page' => $page,
            'per_page' => $perPage
        ]);
        
        $setups = $result['data'];
        $totalSetups = $result['total'];
        $totalPages = ceil($totalSetups / $perPage);
        
        // Get available timeframes and patterns for filters
        $timeframes = [
            '1m' => '1 Minute',
            '5m' => '5 Minutes',
            '15m' => '15 Minutes',
            '1h' => '1 Hour',
            '4h' => '4 Hours',
            '1d' => '1 Day',
            '1w' => '1 Week'
        ];
        
        $chartPatterns = [
            'head_shoulders' => 'Head and Shoulders',
            'double_top' => 'Double Top',
            'double_bottom' => 'Double Bottom',
            'triangle' => 'Triangle',
            'flag' => 'Flag',
            'pennant' => 'Pennant',
            'wedge' => 'Wedge'
        ];
        
        // Pass data to view
        ob_start();
        include __DIR__ . '/../../views/setup/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/main.php';
    }

    public function create() {
    $user_id = $_SESSION['user_id'] ?? null;
    $csrf_token = CsrfMiddleware::generateToken();
    
    // Get form data from session if it exists (for repopulating after validation errors)
    $formData = $_SESSION['form_data'] ?? [];
    $validationErrors = $_SESSION['validation_errors'] ?? [];
    
    // Clear the session data after retrieving it
    unset($_SESSION['form_data']);
    unset($_SESSION['validation_errors']);
    
    // Get available timeframes for the form
    $timeframes = [
        '1m' => '1 Minute',
        '5m' => '5 Minutes',
        '15m' => '15 Minutes',
        '1h' => '1 Hour',
        '4h' => '4 Hours',
        '1d' => 'Daily',
        '1w' => 'Weekly'
    ];
    
    // Get available chart patterns for the form
    $chartPatterns = [
        'head_shoulders' => 'Head and Shoulders',
        'double_top' => 'Double Top/Bottom',
        'triangle' => 'Triangle',
        'flag' => 'Flag/Pennant',
        'wedge' => 'Wedge',
        'channel' => 'Channel',
        'other' => 'Other'
    ];

    ob_start();
    include __DIR__ . '/../../views/setup/create.php';
    $content = ob_get_clean();
    include __DIR__ . '/../../views/layouts/main.php';
}

    public function store() {
    // Debug: Log the request
    error_log('Form submitted: ' . print_r($_POST, true));
    
    // Verify CSRF token
    if (!CsrfMiddleware::verify()) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Invalid CSRF token. Please try again.'
        ];
        header('Location: /setup/create');
        exit;
    }
    
    $user_id = $_SESSION['user_id'] ?? null;
    
    // Prepare the setup data from the form
    $setupData = [
        'name' => $_POST['name'] ?? '',
        'market_conditions' => $_POST['market_conditions'] ?? [],
        'primary_timeframe' => $_POST['primary_timeframe'] ?? null,
        'confirmation_timeframe' => $_POST['confirmation_timeframe'] ?? null,
        'entry_criteria' => $_POST['entry_criteria'] ?? null,
        'take_profit' => $_POST['take_profit'] ?? null,
        'stop_loss' => $_POST['stop_loss'] ?? null,
        'invalidation_criteria' => $_POST['invalidation_criteria'] ?? null,
        'risk_percentage' => !empty($_POST['risk_percentage']) ? (float)$_POST['risk_percentage'] : null,
        'risk_notes' => $_POST['risk_notes'] ?? null,
        'indicators' => $_POST['indicators'] ?? [],
        'chart_pattern' => $_POST['chart_pattern'] ?? null,
        'pattern_description' => $_POST['pattern_description'] ?? null,
        'checklist' => $_POST['checklist'] ?? [],
        'description' => $_POST['description'] ?? null
    ];
    
    // Create the setup using the service
    $result = $this->setupService->createSetup($user_id, $setupData);
    
    if ($result['success']) {
        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => $result['message'] ?? 'Trading setup created successfully!'
        ];
        header('Location: /setup/' . $result['setupId']);
    } else {
        // Store form data in session to repopulate form
        $_SESSION['form_data'] = $setupData;
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => $result['error'] ?? 'Failed to create trading setup. Please check the form and try again.'
        ];
        
        // Add validation errors if they exist
        if (!empty($result['errors'])) {
            $_SESSION['validation_errors'] = $result['errors'];
        }
        
        header('Location: /setup/create');
    }
    exit;
}
    
    public function show($id) {
    $user_id = $_SESSION['user_id'] ?? null;
    $csrf_token = CsrfMiddleware::generateToken();
    
    // Get the setup to show
    $setup = $this->setupModel->get($id);
    
    if (!$setup) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Setup not found'
        ];
        header('Location: /setup');
        exit;
    }
    
    // Decode JSON fields
    $setup['market_conditions'] = json_decode($setup['market_conditions'] ?? '[]', true);
    $setup['indicators'] = json_decode($setup['indicators'] ?? '[]', true);
    $setup['checklist'] = json_decode($setup['checklist'] ?? '[]', true);
    
    ob_start();
    include __DIR__ . '/../../views/setup/show.php';
    $content = ob_get_clean();
    include __DIR__ . '/../../views/layouts/main.php';
} 
    
    public function edit($id) {
        $user_id = $_SESSION['user_id'] ?? null;
        $csrf_token = CsrfMiddleware::generateToken();
        
        // Get the setup to edit
        $setup = $this->setupModel->get($id);
        
        if (!$setup) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Setup not found'
            ];
            header('Location: /setup');
            exit;
        }
        
        // Decode JSON fields
        $setup['market_conditions'] = json_decode($setup['market_conditions'] ?? '[]', true);
        $setup['indicators'] = json_decode($setup['indicators'] ?? '[]', true);
        $setup['checklist'] = json_decode($setup['checklist'] ?? '[]', true);
        $setup['screenshots'] = json_decode($setup['screenshots'] ?? '[]', true);
        
        // Get available timeframes for the form
        $timeframes = [
            '1m' => '1 Minute',
            '5m' => '5 Minutes',
            '15m' => '15 Minutes',
            '1h' => '1 Hour',
            '4h' => '4 Hours',
            '1d' => 'Daily',
            '1w' => 'Weekly'
        ];
        
        // Get available chart patterns for the form
        $chartPatterns = [
            'head_shoulders' => 'Head and Shoulders',
            'double_top' => 'Double Top/Bottom',
            'triangle' => 'Triangle',
            'flag' => 'Flag/Pennant',
            'wedge' => 'Wedge',
            'channel' => 'Channel',
            'other' => 'Other'
        ];
        
        // Get market conditions
        $marketConditions = [
            'trending' => 'Trending Market',
            'ranging' => 'Ranging Market',
            'volatile' => 'High Volatility',
            'low_vol' => 'Low Volatility',
            'news' => 'News Event',
            'pre_market' => 'Pre-Market',
            'post_market' => 'After Hours'
        ];
        
        // Get indicators
        $indicators = [
            'sma' => 'Simple Moving Average (SMA)',
            'ema' => 'Exponential Moving Average (EMA)',
            'rsi' => 'Relative Strength Index (RSI)',
            'macd' => 'Moving Average Convergence Divergence (MACD)',
            'bollinger' => 'Bollinger Bands',
            'stoch' => 'Stochastic Oscillator',
            'volume' => 'Volume',
            'vwap' => 'Volume Weighted Average Price (VWAP)'
        ];
        
        // Include the view with all necessary variables
        ob_start();
        include __DIR__ . '/../../views/setup/edit.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/main.php';
    }
    
    public function update($id) {
        // Verify CSRF token
        if (!CsrfMiddleware::verify()) {
            $_SESSION['error'] = 'Invalid CSRF token';
            header("Location: /setup/{$id}/edit");
            exit;
        }
         // Debug: Log the request method and data
    error_log('Update method called. Method: ' . $_SERVER['REQUEST_METHOD']);
    error_log('POST data: ' . print_r($_POST, true));
    error_log('PUT data: ' . print_r(file_get_contents('php://input'), true));
        
        $user_id = $_SESSION['user_id'] ?? null;
        
        // Prepare the setup data from the form
        $setupData = [
            'name' => $_POST['name'] ?? '',
            'market_conditions' => $_POST['market_conditions'] ?? [],
            'primary_timeframe' => $_POST['primary_timeframe'] ?? null,
            'confirmation_timeframe' => $_POST['confirmation_timeframe'] ?? null,
            'entry_criteria' => $_POST['entry_criteria'] ?? null,
            'take_profit' => $_POST['take_profit'] ?? null,
            'stop_loss' => $_POST['stop_loss'] ?? null,
            'invalidation_criteria' => $_POST['invalidation_criteria'] ?? null,
            'risk_percentage' => !empty($_POST['risk_percentage']) ? (float)$_POST['risk_percentage'] : null,
            'risk_notes' => $_POST['risk_notes'] ?? null,
            'indicators' => $_POST['indicators'] ?? [],
            'chart_pattern' => $_POST['chart_pattern'] ?? null,
            'pattern_description' => $_POST['pattern_description'] ?? null,
            'checklist' => $_POST['checklist'] ?? [],
            'description' => $_POST['description'] ?? null
        ];
        
        // Update the setup using the service
        $result = $this->setupService->update($id, $setupData);
        
        if ($result['success']) {
            $_SESSION['success'] = $result['message'] ?? 'Trading setup updated successfully!';
            header('Location: /setup');
        } else {
            // Store form data in session to repopulate form
            $_SESSION['form_data'] = $setupData;
            $_SESSION['error'] = $result['error'] ?? 'Failed to update trading setup. Please try again.';
            if (!empty($result['errors'])) {
                $_SESSION['validation_errors'] = $result['errors'];
            }
            header("Location: /setup/{$id}/edit");
        }
        exit;
    }
    
    public function delete($id) {
        // Verify CSRF token for security
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_token'])) {
            if (!CsrfMiddleware::verify()) {
                $_SESSION['error'] = 'Invalid CSRF token';
                header('Location: /setup');
                exit;
            }
            
            $result = $this->setupModel->delete($id);
            
            if ($result) {
                $_SESSION['success'] = 'Trading setup deleted successfully!';
            } else {
                $_SESSION['error'] = 'Failed to delete trading setup';
            }
            
            header('Location: /setup');
            exit;
        }
        
        // If not a POST request, show confirmation page
        $csrf_token = CsrfMiddleware::generateToken();
        $setup = $this->setupModel->get($id);
        
        if (!$setup) {
            $_SESSION['error'] = 'Setup not found';
            header('Location: /setup');
            exit;
        }
        
        ob_start();
        include __DIR__ . '/../../views/setup/delete.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/main.php';
    }
}
