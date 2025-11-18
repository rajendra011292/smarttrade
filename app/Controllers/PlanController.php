<?php
namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Services\PlanService;
use App\Models\Plan;
use App\Models\MarketData;

class PlanController {
    private $planService;
    private $planModel;
    private $marketModel;
    
    public function __construct() {
        AuthMiddleware::handle();
        $this->planService = new PlanService();
        $this->planModel = new Plan();
        $this->marketModel = new MarketData();
    }
    
/**
 * Show plans list
 */
public function index() {
    $user_id = $_SESSION['user_id'] ?? null;
    $csrf_token = CsrfMiddleware::generateToken();
    
    // Parse query string manually if $_GET is not set correctly
    $status = null;
    $search = '';
    $page = 1;
    
    if (isset($_SERVER['QUERY_STRING']) && !empty($_SERVER['QUERY_STRING'])) {
        parse_str($_SERVER['QUERY_STRING'], $queryParams);
        $status = $queryParams['status'] ?? null;
        $search = $queryParams['search'] ?? '';
        $page = (int)($queryParams['page'] ?? 1);
    } else {
        // Fallback to $_GET
        $status = $_GET['status'] ?? null;
        $search = $_GET['search'] ?? '';
        $page = (int)($_GET['page'] ?? 1);
    }
    
    // DEBUG
    $logFile = __DIR__ . '/../../storage/logs/search-filter-debug.log';
    file_put_contents($logFile, "\n=== SEARCH/FILTER DEBUG " . date('Y-m-d H:i:s') . " ===\n", FILE_APPEND);
    file_put_contents($logFile, "QUERY_STRING: " . ($_SERVER['QUERY_STRING'] ?? 'empty') . "\n", FILE_APPEND);
    file_put_contents($logFile, "_GET array: " . print_r($_GET, true) . "\n", FILE_APPEND);
    file_put_contents($logFile, "status: " . ($status ?? 'null') . "\n", FILE_APPEND);
    file_put_contents($logFile, "search: " . ($search ?? 'null') . "\n", FILE_APPEND);
    file_put_contents($logFile, "page: $page\n", FILE_APPEND);
    
    // Fetch plans
    if ($search) {
        file_put_contents($logFile, "ACTION: Searching for '$search'\n", FILE_APPEND);
        $plans = $this->planModel->search($user_id, $search);
    } else {
        file_put_contents($logFile, "ACTION: Getting plans with status: " . ($status ?? 'all') . "\n", FILE_APPEND);
        $plans = $this->planModel->getByUser($user_id, $status, $page, 50);
    }
    
    file_put_contents($logFile, "Plans returned: " . count($plans) . "\n", FILE_APPEND);
    
    // Get total count
    $total = $this->planModel->countByUser($user_id, $status);
    file_put_contents($logFile, "Total count: $total\n", FILE_APPEND);
    
    $total_pages = ceil($total / 50);
    
    // Get stats
    $stats = $this->planModel->getStats($user_id);
    
    file_put_contents($logFile, "=== END DEBUG ===\n", FILE_APPEND);

    ob_start();
    include __DIR__ . '/../../views/plan/index.php';
    $content = ob_get_clean();
    include __DIR__ . '/../../views/layouts/main.php';
}
    /**
     * Show create plan form
     */
    public function create() {
        $user_id = $_SESSION['user_id'] ?? null;
        $csrf_token = CsrfMiddleware::generateToken();
        
        // Get market bias for default
        $marketData = $this->marketModel->getLatest();
        $default_bias = $marketData['market_bias'] ?? 'neutral';
        
        // Get available timeframes, sectors, setups (mock data for now)
        $timeframes = ['1m', '5m', '15m', '30m', '1h', '4h', 'daily', 'weekly'];
        $sectors = ['IT', 'Banking', 'Pharma', 'Auto', 'Metals', 'Energy', 'FMCG'];
        
        ob_start();
        include __DIR__ . '/../../views/plan/create.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/main.php';
    }
    
    /**
     * Store plan
     */
    public function store() {
        $user_id = $_SESSION['user_id'] ?? null;
        CsrfMiddleware::verify();
        
        $result = $this->planService->createPlan($user_id, $_POST);
        
        $_SESSION['flash'] = [
            'type' => $result['success'] ? 'success' : 'error',
            'message' => $result['message'] ?? ($result['error'] ?? 'Error creating plan')
        ];
        
        if ($result['success']) {
            header('Location: /plan/' . $result['plan_id']);
            exit;
        } else {
            $_SESSION['form_errors'] = $result['errors'] ?? [];
            $_SESSION['form_data'] = $_POST;
            header('Location: /plan/create');
            exit;
        }
    }
    
    /**
     * Show single plan
     */
    public function show() {
        $plan_id = $_GET['id'] ?? null;
        $user_id = $_SESSION['user_id'] ?? null;
        $csrf_token = CsrfMiddleware::generateToken();
        
        if (!$plan_id) {
            header('Location: /plan');
            exit;
        }
        
        $data = $this->planService->getPlanWithEvents($plan_id, $user_id);
        
        if (!$data) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Plan not found'];
            header('Location: /plan');
            exit;
        }
        
        $plan = $data['plan'];
        $events = $data['events'];
        
        // Parse snapshots if JSON
        if (is_string($plan['snapshots'])) {
            $plan['snapshots'] = json_decode($plan['snapshots'], true);
        }
        
        ob_start();
        include __DIR__ . '/../../views/plan/show.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/main.php';
    }
    
    /**
     * Show edit/adjust form
     */
    public function edit() {
        $plan_id = $_GET['id'] ?? null;
        $user_id = $_SESSION['user_id'] ?? null;
        $csrf_token = CsrfMiddleware::generateToken();
        
        if (!$plan_id) {
            header('Location: /plan');
            exit;
        }
        
        $plan = $this->planModel->findById($plan_id);
        
        if (!$plan || $plan['user_id'] != $user_id || $plan['status'] !== 'planned') {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Cannot adjust this plan'];
            header('Location: /plan');
            exit;
        }
        
        // Get dropdowns
        $timeframes = ['1m', '5m', '15m', '30m', '1h', '4h', 'daily', 'weekly'];
        $sectors = ['IT', 'Banking', 'Pharma', 'Auto', 'Metals', 'Energy', 'FMCG'];
        
        ob_start();
        include __DIR__ . '/../../views/plan/adjust.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/main.php';
    }
    
    /**
     * Update plan (adjust)
     */
    public function update() {
        $plan_id = $_POST['plan_id'] ?? null;
        $user_id = $_SESSION['user_id'] ?? null;
        $reason = $_POST['reason_for_adjustment'] ?? '';
        
        CsrfMiddleware::verify();
        
        if (!$plan_id || !$reason) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Plan ID and reason are required'];
            header('Location: /plan/' . $plan_id);
            exit;
        }
        
        $result = $this->planService->adjustPlan($plan_id, $user_id, $_POST, $reason);
        
        $_SESSION['flash'] = [
            'type' => $result['success'] ? 'success' : 'error',
            'message' => $result['message'] ?? ($result['error'] ?? 'Error adjusting plan')
        ];
        
        if ($result['success']) {
            header('Location: /plan/' . $plan_id);
        } else {
            $_SESSION['form_errors'] = $result['errors'] ?? [];
            header('Location: /plan/edit?id=' . $plan_id);
        }
        exit;
    }
    
    /**
     * Execute plan
     */
    /**
 * Show execute confirmation page
 */
public function showExecute() {
    $plan_id = $_GET['id'] ?? null;
    $user_id = $_SESSION['user_id'] ?? null;
    $csrf_token = CsrfMiddleware::generateToken();
    
    if (!$plan_id) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Plan ID is required'];
        header('Location: /plan');
        exit;
    }
    
    $plan = $this->planModel->findById($plan_id);
    
    if (!$plan || $plan['user_id'] != $user_id) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Plan not found or access denied'];
        header('Location: /plan');
        exit;
    }
    
    if ($plan['status'] !== 'planned') {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Only planned positions can be executed'];
        header('Location: /plan/' . $plan_id);
        exit;
    }
    
    // Include the execute view
    ob_start();
    include __DIR__ . '/../../views/plan/execute.php';
    $content = ob_get_clean();
    include __DIR__ . '/../../views/layouts/main.php';
}
 
    /**
     * Cancel plan
     */
    public function cancel() {
        $plan_id = $_POST['plan_id'] ?? null;
        $user_id = $_SESSION['user_id'] ?? null;
        $reason = $_POST['reason_for_cancel'] ?? '';
        
        CsrfMiddleware::verify();
        
        if (!$plan_id || !$reason) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Plan ID and reason are required'];
            header('Location: /plan/' . $plan_id);
            exit;
        }
        
        $result = $this->planService->cancelPlan($plan_id, $user_id, $reason);
        
        $_SESSION['flash'] = [
            'type' => $result['success'] ? 'success' : 'error',
            'message' => $result['message'] ?? 'Error'
        ];
        
        header('Location: /plan');
        exit;
    }
    
    /**
     * Delete plan (hard delete - admin only)
     */
    public function destroy() {
        $plan_id = $_POST['plan_id'] ?? null;
        $user_id = $_SESSION['user_id'] ?? null;
        
        CsrfMiddleware::verify();
        
        $plan = $this->planModel->findById($plan_id);
        
        if (!$plan || $plan['user_id'] != $user_id) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Unauthorized'];
            header('Location: /plan');
            exit;
        }
        
        $result = $this->planModel->delete($plan_id);
        
        $_SESSION['flash'] = [
            'type' => $result ? 'success' : 'error',
            'message' => $result ? 'Plan deleted' : 'Error deleting plan'
        ];
        
        header('Location: /plan');
        exit;
    }
}
?>