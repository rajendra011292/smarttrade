<?php
namespace App\Models;

use App\Database\Connection;
use PDO;

class Setup {
    protected $pdo;
    protected $table = 'setups';
    
    public function __construct() {
        $this->pdo = Connection::getInstance();
    }
       /**
     * Create a new plan
     */
    public function create($data) {
        try {
            // Handle checkboxes and arrays
            $marketConditions = isset($data['market_conditions']) ? json_encode($data['market_conditions']) : null;
            $indicators = isset($data['indicators']) ? json_encode($data['indicators']) : null;
            $checklist = isset($data['checklist']) ? json_encode(array_filter($data['checklist'])) : null;
            $screenshots = isset($data['screenshots']) ? json_encode($data['screenshots']) : null;
            
            $stmt = $this->pdo->prepare(
                "INSERT INTO {$this->table} 
                (user_id, name, market_conditions, primary_timeframe, confirmation_timeframe, 
                 entry_criteria, take_profit, stop_loss, invalidation_criteria, risk_percentage, 
                 risk_notes, indicators, chart_pattern, pattern_description, checklist, 
                 description, screenshots, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())"
            );
            
            return $stmt->execute([
                $_SESSION['user_id'] ?? null,
                $data['name'] ?? null,
                $marketConditions,
                $data['primary_timeframe'] ?? null,
                $data['confirmation_timeframe'] ?? null,
                $data['entry_criteria'] ?? null,
                $data['take_profit'] ?? null,
                $data['stop_loss'] ?? null,
                $data['invalidation_criteria'] ?? null,
                $data['risk_percentage'] ?? null,
                $data['risk_notes'] ?? null,
                $indicators,
                $data['chart_pattern'] ?? null,
                $data['pattern_description'] ?? null,
                $checklist,
                $data['description'] ?? null,
                $screenshots
            ]);
        } catch (\Exception $e) {
            error_log("Error creating plan: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get last inserted setup ID
     */
    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }
    /**
     * Get all setups with optional filtering, sorting, and pagination
     * 
     * @param array $params Array containing:
     *   - filters: array of filter conditions
     *   - sort: field to sort by
     *   - order: ASC or DESC
     *   - page: current page number
     *   - per_page: items per page
     * @return array Array containing 'data' and 'total' count
     */
    public function getAll($params = []) {
        $filters = $params['filters'] ?? [];
        $sort = $params['sort'] ?? 'created_at';
        $order = strtoupper($params['order'] ?? 'DESC');
        $page = max(1, (int)($params['page'] ?? 1));
        $perPage = (int)($params['per_page'] ?? 10);
        $offset = ($page - 1) * $perPage;
        
        // Start building the query
        $where = [];
        $queryParams = [];
        
        // Apply filters
        if (!empty($filters['search'])) {
            $where[] = "(name LIKE :search OR description LIKE :search)";
            $queryParams[':search'] = "%{$filters['search']}%";
        }
        
        if (!empty($filters['timeframe'])) {
            $where[] = "primary_timeframe = :timeframe";
            $queryParams[':timeframe'] = $filters['timeframe'];
        }
        
        if (!empty($filters['chart_pattern'])) {
            $where[] = "chart_pattern = :chart_pattern";
            $queryParams[':chart_pattern'] = $filters['chart_pattern'];
        }
        
        // Add user filter if needed
        if (isset($_SESSION['user_id'])) {
            $where[] = "user_id = :user_id";
            $queryParams[':user_id'] = $_SESSION['user_id'];
        }
        
        // Build WHERE clause
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        // Get total count for pagination
        $countStmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM {$this->table} $whereClause");
        $countStmt->execute($queryParams);
        $total = (int)$countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Validate sort field to prevent SQL injection
        $allowedSortFields = ['name', 'created_at', 'primary_timeframe'];
        $sort = in_array($sort, $allowedSortFields) ? $sort : 'created_at';
        $order = in_array(strtoupper($order), ['ASC', 'DESC']) ? $order : 'DESC';
        
        // Build and execute the main query
        $sql = "SELECT * FROM {$this->table} $whereClause 
                ORDER BY $sort $order 
                LIMIT :limit OFFSET :offset";
                
        $stmt = $this->pdo->prepare($sql);
        
        // Bind parameters
        foreach ($queryParams as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return [
            'data' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total
        ];
    }
    public function get($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function update($id, $data) {
        // Handle checkboxes and arrays
        $marketConditions = isset($data['market_conditions']) ? json_encode($data['market_conditions']) : null;
        $indicators = isset($data['indicators']) ? json_encode($data['indicators']) : null;
        $checklist = isset($data['checklist']) ? json_encode(array_filter($data['checklist'])) : null;
        
        $sql = "UPDATE {$this->table} SET 
            name = :name,
            market_conditions = :market_conditions,
            primary_timeframe = :primary_timeframe,
            confirmation_timeframe = :confirmation_timeframe,
            entry_criteria = :entry_criteria,
            take_profit = :take_profit,
            stop_loss = :stop_loss,
            invalidation_criteria = :invalidation_criteria,
            risk_percentage = :risk_percentage,
            risk_notes = :risk_notes,
            indicators = :indicators,
            chart_pattern = :chart_pattern,
            pattern_description = :pattern_description,
            checklist = :checklist,
            description = :description,
            updated_at = NOW()";
            
        // Only update screenshots if new ones are provided
        if (isset($data['screenshots'])) {
            $sql .= ", screenshots = :screenshots";
        }
        
        $sql .= " WHERE id = :id";
        
        $params = [
            'id' => $id,
            'name' => $data['name'] ?? null,
            'market_conditions' => $marketConditions,
            'primary_timeframe' => $data['primary_timeframe'] ?? null,
            'confirmation_timeframe' => $data['confirmation_timeframe'] ?? null,
            'entry_criteria' => $data['entry_criteria'] ?? null,
            'take_profit' => $data['take_profit'] ?? null,
            'stop_loss' => $data['stop_loss'] ?? null,
            'invalidation_criteria' => $data['invalidation_criteria'] ?? null,
            'risk_percentage' => $data['risk_percentage'] ?? null,
            'risk_notes' => $data['risk_notes'] ?? null,
            'indicators' => $indicators,
            'chart_pattern' => $data['chart_pattern'] ?? null,
            'pattern_description' => $data['pattern_description'] ?? null,
            'checklist' => $checklist,
            'description' => $data['description'] ?? null
        ];
        
        if (isset($data['screenshots'])) {
            $params['screenshots'] = json_encode($data['screenshots']);
        }
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}