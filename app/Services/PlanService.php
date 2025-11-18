<?php
namespace App\Services;

use App\Models\Plan;
use App\Models\PlanEvent;

class PlanService {
    private $planModel;
    private $planEventModel;
    
    public function __construct() {
        $this->planModel = new Plan();
        $this->planEventModel = new PlanEvent();
    }
    
    /**
     * Validate plan data
     */
    public function validatePlan($data) {
        $errors = [];
        
        // Required fields
        if (empty($data['symbol'])) {
            $errors['symbol'] = 'Symbol is required';
        }
        
        if (empty($data['timeframe'])) {
            $errors['timeframe'] = 'Timeframe is required';
        }
        
        if (empty($data['entry_price']) || !is_numeric($data['entry_price'])) {
            $errors['entry_price'] = 'Valid entry price is required';
        }
        
        if (empty($data['stop_loss']) || !is_numeric($data['stop_loss'])) {
            $errors['stop_loss'] = 'Valid stop loss is required';
        }
        
        if (empty($data['take_profit']) || !is_numeric($data['take_profit'])) {
            $errors['take_profit'] = 'Valid take profit is required';
        }
        
        if (empty($data['capital']) || !is_numeric($data['capital']) || $data['capital'] <= 0) {
            $errors['capital'] = 'Valid capital amount is required';
        }
        
        if (empty($data['risk_percent']) || !is_numeric($data['risk_percent']) || $data['risk_percent'] <= 0 || $data['risk_percent'] > 5) {
            $errors['risk_percent'] = 'Risk % must be between 0.1 and 5';
        }
        
        // Validate entry/SL/TP relationships
        $entry = floatval($data['entry_price']);
        $sl = floatval($data['stop_loss']);
        $tp = floatval($data['take_profit']);
        
        if ($entry > 0) {
            // Long position validation: SL < Entry < TP
            if ($sl >= $entry) {
                $errors['stop_loss'] = 'Stop loss must be below entry price for long positions';
            }
            
            if ($tp <= $entry) {
                $errors['take_profit'] = 'Take profit must be above entry price for long positions';
            }
        }
        
        // Confidence and emotion should be 1-5 if provided
        if (!empty($data['confidence_level'])) {
            if (!is_numeric($data['confidence_level']) || $data['confidence_level'] < 1 || $data['confidence_level'] > 5) {
                $errors['confidence_level'] = 'Confidence must be between 1 and 5';
            }
        }
        
        if (!empty($data['emotion'])) {
            if (!is_numeric($data['emotion']) || $data['emotion'] < 1 || $data['emotion'] > 5) {
                $errors['emotion'] = 'Emotion must be between 1 and 5';
            }
        }
        
        return empty($errors) ? ['valid' => true] : ['valid' => false, 'errors' => $errors];
    }
    
    /**
     * Calculate risk matrix (server-side only)
     */
    public function calculateRiskMatrix($entry, $sl, $tp, $capital, $riskPercent) {
        try {
            $entry = floatval($entry);
            $sl = floatval($sl);
            $tp = floatval($tp);
            $capital = floatval($capital);
            $riskPercent = floatval($riskPercent);
            
            // Calculate position size based on risk
            $riskAmount = ($capital * $riskPercent) / 100;
            $pointsAtRisk = abs($entry - $sl);
            
            if ($pointsAtRisk == 0) {
                return ['error' => 'Entry and stop loss cannot be the same'];
            }
            
            $positionSize = $riskAmount / $pointsAtRisk;
            $capitalUsed = $positionSize * $entry;
            
            // Calculate potential profit
            $pointsAtProfit = abs($tp - $entry);
            $potentialProfit = $positionSize * $pointsAtProfit;
            
            // Calculate reward-to-risk ratio
            $rewardRatio = $pointsAtProfit / $pointsAtRisk;
            
            return [
                'position_size' => round($positionSize, 2),
                'capital_used' => round($capitalUsed, 2),
                'reward_ratio' => round($rewardRatio, 2),
                'estimated_profit' => round($potentialProfit, 2),
                'risk_amount' => round($riskAmount, 2)
            ];
        } catch (\Exception $e) {
            return ['error' => 'Calculation error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Create plan
     */
    public function createPlan($userId, $data) {
        // Validate
        $validation = $this->validatePlan($data);
        if (!$validation['valid']) {
            return ['success' => false, 'errors' => $validation['errors']];
        }
        
        // Calculate risk matrix
        $riskMatrix = $this->calculateRiskMatrix(
            $data['entry_price'],
            $data['stop_loss'],
            $data['take_profit'],
            $data['capital'],
            $data['risk_percent']
        );
        
        if (isset($riskMatrix['error'])) {
            return ['success' => false, 'error' => $riskMatrix['error']];
        }
        
        // Prepare plan data
        $planData = [
            'user_id' => $userId,
            'symbol' => strtoupper($data['symbol']),
            'sector' => $data['sector'] ?? null,
            'timeframe' => $data['timeframe'],
            'market_conditions' => $data['market_conditions'] ?? null,
            'setup_id' => $data['setup_id'] ?? null,
            'entry_price' => $data['entry_price'],
            'stop_loss' => $data['stop_loss'],
            'take_profit' => $data['take_profit'],
            'capital' => $data['capital'],
            'risk_percent' => $data['risk_percent'],
            'position_size' => $riskMatrix['position_size'],
            'capital_used' => $riskMatrix['capital_used'],
            'reward_ratio' => $riskMatrix['reward_ratio'],
            'estimated_profit' => $riskMatrix['estimated_profit'],
            'market_bias' => $data['market_bias'] ?? 'neutral',
            'plan_note' => $data['plan_note'] ?? null,
            'entry_strategy' => $data['entry_strategy'] ?? null,
            'exit_strategy' => $data['exit_strategy'] ?? null,
            'confidence_level' => $data['confidence_level'] ?? null,
            'emotion' => $data['emotion'] ?? null,
            'snapshots' => [
                'risk_matrix' => $riskMatrix,
                'created_at' => date('Y-m-d H:i:s'),
                'timezone' => 'IST'
            ]
        ];
        
        // Save plan
        $result = $this->planModel->create($planData);
        
        if (!$result) {
            return ['success' => false, 'error' => 'Failed to create plan'];
        }
        
        $planId = $this->planModel->lastInsertId();
        
        // Log event
        $this->planEventModel->log($planId, 'create', null, [
            'plan_data' => $planData,
            'action' => 'Plan created'
        ]);
        
        return [
            'success' => true,
            'plan_id' => $planId,
            'message' => 'Plan created successfully',
            'data' => $planData
        ];
    }
    
    /**
     * Update/Adjust plan
     */
    public function adjustPlan($planId, $userId, $data, $reason) {
        // Get existing plan
        $plan = $this->planModel->findById($planId);
        
        if (!$plan) {
            return ['success' => false, 'error' => 'Plan not found'];
        }
        
        if ($plan['user_id'] != $userId) {
            return ['success' => false, 'error' => 'Unauthorized'];
        }
        
        if ($plan['status'] !== 'planned') {
            return ['success' => false, 'error' => 'Only planned positions can be adjusted'];
        }
        
        // Validate new data
        $mergedData = array_merge($plan, $data);
        $validation = $this->validatePlan($mergedData);
        
        if (!$validation['valid']) {
            return ['success' => false, 'errors' => $validation['errors']];
        }
        
        // Calculate new risk matrix if prices changed
        $newRiskMatrix = $this->calculateRiskMatrix(
            $data['entry_price'] ?? $plan['entry_price'],
            $data['stop_loss'] ?? $plan['stop_loss'],
            $data['take_profit'] ?? $plan['take_profit'],
            $data['capital'] ?? $plan['capital'],
            $data['risk_percent'] ?? $plan['risk_percent']
        );
        
        if (isset($newRiskMatrix['error'])) {
            return ['success' => false, 'error' => $newRiskMatrix['error']];
        }
        
        // Prepare update data
        $updateData = [
            'entry_price' => $data['entry_price'] ?? $plan['entry_price'],
            'stop_loss' => $data['stop_loss'] ?? $plan['stop_loss'],
            'take_profit' => $data['take_profit'] ?? $plan['take_profit'],
            'capital' => $data['capital'] ?? $plan['capital'],
            'risk_percent' => $data['risk_percent'] ?? $plan['risk_percent'],
            'plan_note' => $data['plan_note'] ?? $plan['plan_note'],
            'entry_strategy' => $data['entry_strategy'] ?? $plan['entry_strategy'],
            'exit_strategy' => $data['exit_strategy'] ?? $plan['exit_strategy'],
            'confidence_level' => $data['confidence_level'] ?? $plan['confidence_level'],
            'position_size' => $newRiskMatrix['position_size'],
            'capital_used' => $newRiskMatrix['capital_used'],
            'reward_ratio' => $newRiskMatrix['reward_ratio'],
            'estimated_profit' => $newRiskMatrix['estimated_profit']
        ];
        
        // Update plan
        $result = $this->planModel->update($planId, $updateData);
        
        if (!$result) {
            return ['success' => false, 'error' => 'Failed to adjust plan'];
        }
        
        // Log event with diff
        $diff = [];
        foreach ($updateData as $key => $value) {
            if ($plan[$key] != $value) {
                $diff[$key] = ['old' => $plan[$key], 'new' => $value];
            }
        }
        
        $this->planEventModel->log($planId, 'adjust', $reason, [
            'changes' => $diff,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        
        return ['success' => true, 'message' => 'Plan adjusted successfully'];
    }
    
    /**
     * Execute plan (convert to position)
     */
    public function executePlan($planId, $userId, $reason) {
        $plan = $this->planModel->findById($planId);
        
        if (!$plan) {
            return ['success' => false, 'error' => 'Plan not found'];
        }
        
        if ($plan['user_id'] != $userId) {
            return ['success' => false, 'error' => 'Unauthorized'];
        }
        
        if ($plan['status'] !== 'planned') {
            return ['success' => false, 'error' => 'Only planned positions can be executed'];
        }
        
        // Update plan status to executed
        $result = $this->planModel->updateStatus($planId, 'executed');
        
        if (!$result) {
            return ['success' => false, 'error' => 'Failed to execute plan'];
        }
        
        // Log event
        $this->planEventModel->log($planId, 'execute', $reason, [
            'execution_date' => date('Y-m-d H:i:s'),
            'executed_by' => $userId
        ]);
        
        return [
            'success' => true,
            'plan_id' => $planId,
            'message' => 'Plan executed successfully',
            'redirect' => "/position/create/{$planId}"
        ];
    }
    
    /**
     * Cancel plan
     */
    public function cancelPlan($planId, $userId, $reason) {
        $plan = $this->planModel->findById($planId);
        
        if (!$plan) {
            return ['success' => false, 'error' => 'Plan not found'];
        }
        
        if ($plan['user_id'] != $userId) {
            return ['success' => false, 'error' => 'Unauthorized'];
        }
        
        if ($plan['status'] !== 'planned') {
            return ['success' => false, 'error' => 'Only planned positions can be cancelled'];
        }
        
        // Update status
        $result = $this->planModel->updateStatus($planId, 'cancelled');
        
        if (!$result) {
            return ['success' => false, 'error' => 'Failed to cancel plan'];
        }
        
        // Log event
        $this->planEventModel->log($planId, 'cancel', $reason, [
            'cancelled_at' => date('Y-m-d H:i:s'),
            'cancelled_by' => $userId
        ]);
        
        return ['success' => true, 'message' => 'Plan cancelled successfully'];
    }
    
    /**
     * Get plan with events
     */
    public function getPlanWithEvents($planId, $userId) {
        $plan = $this->planModel->findById($planId);
        
        if (!$plan || $plan['user_id'] != $userId) {
            return null;
        }
        
        $events = $this->planEventModel->getByPlanId($planId);
        
        return [
            'plan' => $plan,
            'events' => $events
        ];
    }
}
?>