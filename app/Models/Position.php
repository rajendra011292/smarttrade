<?php
namespace App\Models;

use App\Database\Connection;
use PDO;

class Position {
    protected $pdo;
    protected $table = 'positions';
    
    public function __construct() {
        $this->pdo = Connection::getInstance();
    }
    
    /**
     * Create a new position from executed plan
     */
    public function create($data) {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO {$this->table} 
                (user_id, plan_id, symbol, sector, timeframe, market_conditions, setup_id,
                 entry_price, stop_loss, take_profit, capital, risk_percent, 
                 position_size, capital_used, reward_ratio, estimated_profit,
                 market_bias, plan_note, entry_strategy, exit_strategy,
                 confidence_level, emotion, execution_reason, execution_date,
                 status, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())"
            );
            
            return $stmt->execute([
                $data['user_id'],
                $data['plan_id'],
                $data['symbol'],
                $data['sector'] ?? null,
                $data['timeframe'],
                $data['market_conditions'] ?? null,
                $data['setup_id'] ?? null,
                $data['entry_price'],
                $data['stop_loss'],
                $data['take_profit'],
                $data['capital'],
                $data['risk_percent'],
                $data['position_size'],
                $data['capital_used'],
                $data['reward_ratio'],
                $data['estimated_profit'],
                $data['market_bias'],
                $data['plan_note'] ?? null,
                $data['entry_strategy'] ?? null,
                $data['exit_strategy'] ?? null,
                $data['confidence_level'] ?? null,
                $data['emotion'] ?? null,
                $data['execution_reason'],
                $data['execution_date'],
                'open'
            ]);
        } catch (\Exception $e) {
            error_log("Error creating position: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get last inserted position ID
     */
    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }
    
    /**
     * Find position by ID
     */
    public function findById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error finding position: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Find position by plan ID
     */
    public function findByPlanId($planId) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE plan_id = ? LIMIT 1");
            $stmt->execute([$planId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error finding position by plan: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get all positions for user with pagination
     */
    public function getByUser($userId, $status = null, $page = 1, $limit = 50) {
        try {
            $offset = ($page - 1) * $limit;
            
            $query = "SELECT * FROM {$this->table} WHERE user_id = ?";
            $params = [$userId];
            
            if ($status) {
                $query .= " AND status = ?";
                $params[] = $status;
            }
            
            $query .= " ORDER BY created_at DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error fetching user positions: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Count positions for user
     */
    public function countByUser($userId, $status = null) {
        try {
            $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE user_id = ?";
            $params = [$userId];
            
            if ($status) {
                $query .= " AND status = ?";
                $params[] = $status;
            }
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] ?? 0;
        } catch (\Exception $e) {
            error_log("Error counting positions: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Update position
     */
    public function update($id, $data) {
        try {
            $updates = [];
            $values = [];
            
            $allowedFields = [
                'entry_price', 'stop_loss', 'take_profit', 'capital', 'risk_percent',
                'position_size', 'capital_used', 'reward_ratio', 'estimated_profit',
                'market_bias', 'plan_note', 'entry_strategy', 'exit_strategy',
                'confidence_level', 'emotion', 'status', 'exit_price', 'exit_date',
                'profit_loss', 'profit_loss_percent', 'exit_reason'
            ];
            
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updates[] = "$field = ?";
                    $values[] = $data[$field];
                }
            }
            
            if (empty($updates)) {
                return false;
            }
            
            $updates[] = "updated_at = NOW()";
            $values[] = $id;
            
            $query = "UPDATE {$this->table} SET " . implode(", ", $updates) . " WHERE id = ?";
            $stmt = $this->pdo->prepare($query);
            return $stmt->execute($values);
        } catch (\Exception $e) {
            error_log("Error updating position: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update position status
     */
    public function updateStatus($id, $status) {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE {$this->table} SET status = ?, updated_at = NOW() WHERE id = ?"
            );
            return $stmt->execute([$status, $id]);
        } catch (\Exception $e) {
            error_log("Error updating position status: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Close position
     */
    public function close($id, $exitPrice, $exitDate, $exitReason) {
        try {
            $position = $this->findById($id);
            if (!$position) {
                return false;
            }
            
            // Calculate profit/loss
            $profitLoss = ($exitPrice - $position['entry_price']) * $position['position_size'];
            $profitLossPercent = (($exitPrice - $position['entry_price']) / $position['entry_price']) * 100;
            
            $stmt = $this->pdo->prepare(
                "UPDATE {$this->table} 
                 SET status = 'closed', exit_price = ?, exit_date = ?, exit_reason = ?,
                     profit_loss = ?, profit_loss_percent = ?, updated_at = NOW()
                 WHERE id = ?"
            );
            
            return $stmt->execute([
                $exitPrice,
                $exitDate,
                $exitReason,
                $profitLoss,
                $profitLossPercent,
                $id
            ]);
        } catch (\Exception $e) {
            error_log("Error closing position: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get position statistics for user
     */
    public function getStats($userId) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT 
                    COUNT(*) as total_positions,
                    COUNT(CASE WHEN status = 'open' THEN 1 END) as open_positions,
                    COUNT(CASE WHEN status = 'closed' THEN 1 END) as closed_positions,
                    AVG(CASE WHEN status = 'closed' THEN reward_ratio END) as avg_rr,
                    SUM(CASE WHEN status = 'closed' THEN profit_loss END) as total_profit,
                    COUNT(CASE WHEN status = 'closed' AND profit_loss > 0 THEN 1 END) as winning_trades,
                    COUNT(CASE WHEN status = 'closed' AND profit_loss < 0 THEN 1 END) as losing_trades
                 FROM {$this->table}
                 WHERE user_id = ?"
            );
            $stmt->execute([$userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error getting position stats: " . $e->getMessage());
            return null;
        }
    }
}
?>
