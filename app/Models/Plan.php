<?php
namespace App\Models;

use App\Database\Connection;
use PDO;

class Plan {
    protected $pdo;
    protected $table = 'plans';
    
    public function __construct() {
        $this->pdo = Connection::getInstance();
    }
    
    /**
     * Create a new plan
     */
    public function create($data) {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO {$this->table} 
                (user_id, symbol, sector, timeframe, market_conditions, setup_id, entry_price, 
                 stop_loss, take_profit, capital, risk_percent, position_size, capital_used, 
                 reward_ratio, estimated_profit, market_bias, plan_note, entry_strategy, 
                 exit_strategy, confidence_level, emotion, status, snapshots, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())"
            );
            
            return $stmt->execute([
                $data['user_id'],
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
                'planned',
                json_encode($data['snapshots'] ?? []),
            ]);
        } catch (\Exception $e) {
            error_log("Error creating plan: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get last inserted plan ID
     */
    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }
    
    /**
     * Find plan by ID
     */
    public function findById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error finding plan: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get all plans for user with pagination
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
            
            // IMPORTANT: LIMIT and OFFSET must be integers, not parameters
            $query .= " ORDER BY created_at DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            error_log("Found " . count($result) . " plans for user $userId");
            
            return $result;
        } catch (\Exception $e) {
            error_log("Error fetching user plans: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Count plans for user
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
            error_log("Error counting plans: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Update plan
     */
    public function update($id, $data) {
        try {
            $updates = [];
            $values = [];
            
            $allowedFields = [
                'symbol', 'sector', 'timeframe', 'market_conditions', 'setup_id',
                'entry_price', 'stop_loss', 'take_profit', 'capital', 'risk_percent',
                'position_size', 'capital_used', 'reward_ratio', 'estimated_profit',
                'market_bias', 'plan_note', 'entry_strategy', 'exit_strategy',
                'confidence_level', 'emotion', 'status', 'snapshots'
            ];
            
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updates[] = "$field = ?";
                    if ($field === 'snapshots' && is_array($data[$field])) {
                        $values[] = json_encode($data[$field]);
                    } else {
                        $values[] = $data[$field];
                    }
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
            error_log("Error updating plan: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update plan status
     */
    public function updateStatus($id, $status) {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE {$this->table} SET status = ?, updated_at = NOW() WHERE id = ?"
            );
            return $stmt->execute([$status, $id]);
        } catch (\Exception $e) {
            error_log("Error updating plan status: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Search plans
     */
    public function search($userId, $query, $limit = 10) {
        try {
            $searchTerm = "%{$query}%";
            
            // IMPORTANT: LIMIT must be integer, not parameter
            $sql = "SELECT * FROM {$this->table} 
                    WHERE user_id = ? AND (symbol LIKE ? OR sector LIKE ?)
                    ORDER BY created_at DESC LIMIT " . (int)$limit;
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId, $searchTerm, $searchTerm]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error searching plans: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Filter plans
     */
    public function filter($userId, $filters = []) {
        try {
            $query = "SELECT * FROM {$this->table} WHERE user_id = ?";
            $params = [$userId];
            
            if (!empty($filters['status'])) {
                $query .= " AND status = ?";
                $params[] = $filters['status'];
            }
            
            if (!empty($filters['symbol'])) {
                $query .= " AND symbol = ?";
                $params[] = $filters['symbol'];
            }
            
            if (!empty($filters['sector'])) {
                $query .= " AND sector = ?";
                $params[] = $filters['sector'];
            }
            
            if (!empty($filters['market_bias'])) {
                $query .= " AND market_bias = ?";
                $params[] = $filters['market_bias'];
            }
            
            if (!empty($filters['confidence_min'])) {
                $query .= " AND confidence_level >= ?";
                $params[] = $filters['confidence_min'];
            }
            
            $query .= " ORDER BY created_at DESC";
            
            if (!empty($filters['limit'])) {
                $query .= " LIMIT " . (int)$filters['limit'];
            }
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error filtering plans: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Soft delete plan
     */
    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE {$this->table} SET deleted_at = NOW(), updated_at = NOW() WHERE id = ?"
            );
            return $stmt->execute([$id]);
        } catch (\Exception $e) {
            error_log("Error deleting plan: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get plan statistics for user
     */
    public function getStats($userId) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT 
                    COUNT(*) as total_plans,
                    COUNT(CASE WHEN status = 'planned' THEN 1 END) as planned,
                    COUNT(CASE WHEN status = 'executed' THEN 1 END) as executed,
                    COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled,
                    AVG(CASE WHEN status = 'executed' THEN reward_ratio END) as avg_rr,
                    SUM(CASE WHEN status = 'executed' THEN estimated_profit END) as total_profit
                 FROM {$this->table}
                 WHERE user_id = ?"
            );
            $stmt->execute([$userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error getting plan stats: " . $e->getMessage());
            return null;
        }
    }
}

/**
 * PlanEvent Model - Event Logging for Plans
 */
class PlanEvent {
    protected $pdo;
    protected $table = 'plan_events';
    
    public function __construct() {
        $this->pdo = Connection::getInstance();
    }
    
    /**
     * Create event log entry
     */
    public function log($planId, $eventType, $reason = null, $snapshot = null) {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO {$this->table} (plan_id, event_type, reason, snapshot, created_at)
                 VALUES (?, ?, ?, ?, NOW())"
            );
            
            return $stmt->execute([
                $planId,
                $eventType,
                $reason,
                $snapshot ? json_encode($snapshot) : null
            ]);
        } catch (\Exception $e) {
            error_log("Error logging plan event: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get events for plan
     */
    public function getByPlanId($planId) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM {$this->table} WHERE plan_id = ? ORDER BY created_at DESC"
            );
            $stmt->execute([$planId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error fetching plan events: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get recent events for user
     */
    public function getRecentByUser($userId, $limit = 20) {
        try {
            // IMPORTANT: LIMIT must be integer, not parameter
            $sql = "SELECT pe.*, p.symbol, p.status 
                    FROM {$this->table} pe
                    JOIN plans p ON pe.plan_id = p.id
                    WHERE p.user_id = ?
                    ORDER BY pe.created_at DESC
                    LIMIT " . (int)$limit;
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error fetching user events: " . $e->getMessage());
            return [];
        }
    }
}
?>