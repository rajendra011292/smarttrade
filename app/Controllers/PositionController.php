<?php
namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Services\PlanService;
use App\Models\Plan;
use App\Models\Position;
use App\Models\PlanEvent;

class PositionController {
    private $planService;
    private $planModel;
    private $positionModel;
    private $planEventModel;
    
    public function __construct() {
        AuthMiddleware::handle();
        $this->planService = new PlanService();
        $this->planModel = new Plan();
        $this->positionModel = new Position();
        $this->planEventModel = new PlanEvent();
    }
    
    /**
     * Store position from executed plan
     */
    public function storeposition() {
        $plan_id = $_POST['plan_id'] ?? null;
        $user_id = $_SESSION['user_id'] ?? null;
        $reason_for_execution = $_POST['reason_for_execution'] ?? '';
        $execution_date = $_POST['execution_date'] ?? date('Y-m-d');
        
        CsrfMiddleware::verify();
        
        // Validate required fields
        if (!$plan_id || !$reason_for_execution) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Plan ID and execution reason are required'];
            header('Location: /plan/' . $plan_id . '/execute');
            exit;
        }
        
        // Get the plan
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
        
        try {
            // Prepare position data with backend-calculated values
            $positionData = [
                'user_id' => $user_id,
                'plan_id' => $plan_id,
                'symbol' => $plan['symbol'],
                'sector' => $plan['sector'],
                'timeframe' => $plan['timeframe'],
                'market_conditions' => $plan['market_conditions'],
                'setup_id' => $plan['setup_id'],
                'entry_price' => floatval($_POST['entry_price'] ?? $plan['entry_price']),
                'stop_loss' => floatval($_POST['stop_loss'] ?? $plan['stop_loss']),
                'take_profit' => floatval($_POST['take_profit'] ?? $plan['take_profit']),
                'capital' => floatval($_POST['capital'] ?? $plan['capital']),
                'risk_percent' => floatval($_POST['risk_percent'] ?? $plan['risk_percent']),
                'market_bias' => $plan['market_bias'],
                'plan_note' => $_POST['plan_note'] ?? $plan['plan_note'],
                'entry_strategy' => $_POST['entry_strategy'] ?? $plan['entry_strategy'],
                'exit_strategy' => $_POST['exit_strategy'] ?? $plan['exit_strategy'],
                'confidence_level' => intval($_POST['confidence_level'] ?? $plan['confidence_level']),
                'emotion' => intval($_POST['emotion'] ?? $plan['emotion']),
                'execution_reason' => $reason_for_execution,
                'execution_date' => $execution_date
            ];
            
            // Backend calculates all risk matrix values
            $riskMatrix = $this->planService->calculateRiskMatrix(
                $positionData['entry_price'],
                $positionData['stop_loss'],
                $positionData['take_profit'],
                $positionData['capital'],
                $positionData['risk_percent']
            );
            
            if (isset($riskMatrix['error'])) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => $riskMatrix['error']];
                header('Location: /plan/' . $plan_id . '/execute');
                exit;
            }
            
            // Add calculated values to position data
            $positionData['position_size'] = $riskMatrix['position_size'];
            $positionData['capital_used'] = $riskMatrix['capital_used'];
            $positionData['reward_ratio'] = $riskMatrix['reward_ratio'];
            $positionData['estimated_profit'] = $riskMatrix['estimated_profit'];
            
            // Create position
            $result = $this->positionModel->create($positionData);
            
            if (!$result) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Failed to create position'];
                header('Location: /plan/' . $plan_id . '/execute');
                exit;
            }
            
            $position_id = $this->positionModel->lastInsertId();
            
            // Update plan status to executed
            $this->planModel->updateStatus($plan_id, 'executed');
            
            // Log plan execution event
            $this->planEventModel->log($plan_id, 'execute', $reason_for_execution, [
                'execution_date' => $execution_date,
                'executed_by' => $user_id,
                'position_id' => $position_id,
                'risk_matrix' => $riskMatrix,
                'timestamp' => date('Y-m-d H:i:s')
            ]);
            
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Plan executed successfully and position created'
            ];
            
            // Redirect to position view
            header('Location: /position/' . $position_id);
            exit;
            
        } catch (\Exception $e) {
            error_log("Error executing plan: " . $e->getMessage());
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Error executing plan: ' . $e->getMessage()];
            header('Location: /plan/' . $plan_id . '/execute');
            exit;
        }
    }
    
    /**
     * Show positions list
     */
    public function index() {
        $user_id = $_SESSION['user_id'] ?? null;
        $csrf_token = CsrfMiddleware::generateToken();
        
        $status = $_GET['status'] ?? null;
        $page = (int)($_GET['page'] ?? 1);
        
        $positions = $this->positionModel->getByUser($user_id, $status, $page, 50);
        $total = $this->positionModel->countByUser($user_id, $status);
        $total_pages = ceil($total / 50);
        
        $stats = $this->positionModel->getStats($user_id);
        
        ob_start();
        include __DIR__ . '/../../views/position/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/main.php';
    }
    
    /**
     * Show single position
     */
    public function show() {
        $position_id = $_GET['id'] ?? null;
        $user_id = $_SESSION['user_id'] ?? null;
        $csrf_token = CsrfMiddleware::generateToken();
        
        if (!$position_id) {
            header('Location: /position');
            exit;
        }
        
        $position = $this->positionModel->findById($position_id);
        
        if (!$position || $position['user_id'] != $user_id) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Position not found'];
            header('Location: /position');
            exit;
        }
        
        // Get related plan if exists
        $plan = null;
        if ($position['plan_id']) {
            $plan = $this->planModel->findById($position['plan_id']);
        }
        
        ob_start();
        include __DIR__ . '/../../views/position/show.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/main.php';
    }
    
    /**
     * Show edit form
     */
    public function edit() {
        $position_id = $_GET['id'] ?? null;
        $user_id = $_SESSION['user_id'] ?? null;
        $csrf_token = CsrfMiddleware::generateToken();
        
        if (!$position_id) {
            header('Location: /position');
            exit;
        }
        
        $position = $this->positionModel->findById($position_id);
        
        if (!$position || $position['user_id'] != $user_id) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Position not found'];
            header('Location: /position');
            exit;
        }
        
        ob_start();
        include __DIR__ . '/../../views/position/edit.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/main.php';
    }
    
    /**
     * Update position
     */
    public function update() {
        $position_id = $_POST['position_id'] ?? null;
        $user_id = $_SESSION['user_id'] ?? null;
        
        CsrfMiddleware::verify();
        
        $position = $this->positionModel->findById($position_id);
        
        if (!$position || $position['user_id'] != $user_id) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Unauthorized'];
            header('Location: /position');
            exit;
        }
        
        $updateData = [];
        
        // Only allow updates for open positions
        if ($position['status'] === 'open') {
            if (isset($_POST['stop_loss'])) {
                $updateData['stop_loss'] = floatval($_POST['stop_loss']);
            }
            if (isset($_POST['take_profit'])) {
                $updateData['take_profit'] = floatval($_POST['take_profit']);
            }
            if (isset($_POST['plan_note'])) {
                $updateData['plan_note'] = $_POST['plan_note'];
            }
        }
        
        if (!empty($updateData)) {
            $result = $this->positionModel->update($position_id, $updateData);
            
            $_SESSION['flash'] = [
                'type' => $result ? 'success' : 'error',
                'message' => $result ? 'Position updated' : 'Error updating position'
            ];
        }
        
        header('Location: /position/' . $position_id);
        exit;
    }
    
    /**
     * Close position
     */
    public function close() {
        $position_id = $_POST['position_id'] ?? null;
        $user_id = $_SESSION['user_id'] ?? null;
        $exit_price = $_POST['exit_price'] ?? null;
        $exit_date = $_POST['exit_date'] ?? date('Y-m-d');
        $exit_reason = $_POST['exit_reason'] ?? '';
        
        CsrfMiddleware::verify();
        
        if (!$position_id || !$exit_price) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Position ID and exit price are required'];
            header('Location: /position/' . $position_id);
            exit;
        }
        
        $position = $this->positionModel->findById($position_id);
        
        if (!$position || $position['user_id'] != $user_id) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Unauthorized'];
            header('Location: /position');
            exit;
        }
        
        if ($position['status'] !== 'open') {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Only open positions can be closed'];
            header('Location: /position/' . $position_id);
            exit;
        }
        
        $result = $this->positionModel->close($position_id, $exit_price, $exit_date, $exit_reason);
        
        $_SESSION['flash'] = [
            'type' => $result ? 'success' : 'error',
            'message' => $result ? 'Position closed successfully' : 'Error closing position'
        ];
        
        header('Location: /position/' . $position_id);
        exit;
    }
}
?>
