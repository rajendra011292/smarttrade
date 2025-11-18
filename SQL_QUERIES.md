# SQL Queries for Positions Table

## Create Positions Table

```sql
CREATE TABLE IF NOT EXISTS positions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    plan_id INT,
    symbol VARCHAR(20) NOT NULL,
    sector VARCHAR(100),
    timeframe VARCHAR(20) NOT NULL,
    market_conditions TEXT,
    setup_id INT,
    entry_price DECIMAL(15, 2) NOT NULL,
    stop_loss DECIMAL(15, 2) NOT NULL,
    take_profit DECIMAL(15, 2) NOT NULL,
    capital DECIMAL(15, 2) NOT NULL,
    risk_percent DECIMAL(10, 2) NOT NULL,
    position_size DECIMAL(15, 2) NOT NULL,
    capital_used DECIMAL(15, 2) NOT NULL,
    reward_ratio DECIMAL(10, 2) NOT NULL,
    estimated_profit DECIMAL(15, 2) NOT NULL,
    market_bias VARCHAR(20),
    plan_note TEXT,
    entry_strategy TEXT,
    exit_strategy TEXT,
    confidence_level INT,
    emotion INT,
    execution_reason TEXT NOT NULL,
    execution_date DATE NOT NULL,
    exit_price DECIMAL(15, 2),
    exit_date DATE,
    exit_reason TEXT,
    profit_loss DECIMAL(15, 2),
    profit_loss_percent DECIMAL(10, 2),
    status VARCHAR(50) DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (plan_id) REFERENCES plans(id) ON DELETE SET NULL,
    FOREIGN KEY (setup_id) REFERENCES setups(id) ON DELETE SET NULL,
    INDEX idx_user_status (user_id, status),
    INDEX idx_symbol (symbol),
    INDEX idx_created_at (created_at),
    INDEX idx_status (status),
    INDEX idx_plan_id (plan_id),
    INDEX idx_user_created (user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## Insert Position (from executed plan)

```sql
INSERT INTO positions 
(user_id, plan_id, symbol, sector, timeframe, market_conditions, setup_id,
 entry_price, stop_loss, take_profit, capital, risk_percent, 
 position_size, capital_used, reward_ratio, estimated_profit,
 market_bias, plan_note, entry_strategy, exit_strategy,
 confidence_level, emotion, execution_reason, execution_date,
 status, created_at, updated_at)
VALUES 
(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'open', NOW(), NOW());
```

## Select Positions by User

```sql
-- Get all open positions for a user
SELECT * FROM positions 
WHERE user_id = ? AND status = 'open'
ORDER BY created_at DESC;

-- Get all closed positions for a user
SELECT * FROM positions 
WHERE user_id = ? AND status = 'closed'
ORDER BY created_at DESC;

-- Get all positions for a user with pagination
SELECT * FROM positions 
WHERE user_id = ?
ORDER BY created_at DESC
LIMIT 50 OFFSET 0;

-- Get positions by status with pagination
SELECT * FROM positions 
WHERE user_id = ? AND status = ?
ORDER BY created_at DESC
LIMIT 50 OFFSET 0;
```

## Select Single Position

```sql
-- Get position by ID
SELECT * FROM positions WHERE id = ?;

-- Get position by plan ID
SELECT * FROM positions WHERE plan_id = ? LIMIT 1;
```

## Update Position

```sql
-- Update position (for adjustments while open)
UPDATE positions 
SET stop_loss = ?, take_profit = ?, plan_note = ?, updated_at = NOW()
WHERE id = ? AND status = 'open';

-- Update position status
UPDATE positions 
SET status = ?, updated_at = NOW()
WHERE id = ?;
```

## Close Position

```sql
-- Close position with exit details and P&L calculation
UPDATE positions 
SET status = 'closed', 
    exit_price = ?, 
    exit_date = ?, 
    exit_reason = ?,
    profit_loss = ?, 
    profit_loss_percent = ?, 
    updated_at = NOW()
WHERE id = ?;
```

## Position Statistics

```sql
-- Get position statistics for a user
SELECT 
    COUNT(*) as total_positions,
    COUNT(CASE WHEN status = 'open' THEN 1 END) as open_positions,
    COUNT(CASE WHEN status = 'closed' THEN 1 END) as closed_positions,
    AVG(CASE WHEN status = 'closed' THEN reward_ratio END) as avg_rr,
    SUM(CASE WHEN status = 'closed' THEN profit_loss END) as total_profit,
    COUNT(CASE WHEN status = 'closed' AND profit_loss > 0 THEN 1 END) as winning_trades,
    COUNT(CASE WHEN status = 'closed' AND profit_loss < 0 THEN 1 END) as losing_trades
FROM positions
WHERE user_id = ?;
```

## Count Positions

```sql
-- Count total positions for user
SELECT COUNT(*) as total FROM positions WHERE user_id = ?;

-- Count open positions for user
SELECT COUNT(*) as total FROM positions WHERE user_id = ? AND status = 'open';

-- Count closed positions for user
SELECT COUNT(*) as total FROM positions WHERE user_id = ? AND status = 'closed';
```

## Search Positions

```sql
-- Search positions by symbol
SELECT * FROM positions 
WHERE user_id = ? AND symbol LIKE ?
ORDER BY created_at DESC
LIMIT 10;

-- Search positions by sector
SELECT * FROM positions 
WHERE user_id = ? AND sector LIKE ?
ORDER BY created_at DESC
LIMIT 10;
```

## Join Queries

```sql
-- Get position with related plan details
SELECT 
    p.*,
    pl.status as plan_status,
    pl.created_at as plan_created_at
FROM positions p
LEFT JOIN plans pl ON p.plan_id = pl.id
WHERE p.id = ?;

-- Get all positions with plan details for user
SELECT 
    p.*,
    pl.status as plan_status,
    pl.created_at as plan_created_at
FROM positions p
LEFT JOIN plans pl ON p.plan_id = pl.id
WHERE p.user_id = ?
ORDER BY p.created_at DESC;
```

## Performance Queries

```sql
-- Get user's best performing positions
SELECT * FROM positions 
WHERE user_id = ? AND status = 'closed'
ORDER BY profit_loss DESC
LIMIT 10;

-- Get user's worst performing positions
SELECT * FROM positions 
WHERE user_id = ? AND status = 'closed'
ORDER BY profit_loss ASC
LIMIT 10;

-- Get positions by timeframe
SELECT 
    timeframe,
    COUNT(*) as count,
    AVG(profit_loss) as avg_profit,
    SUM(CASE WHEN profit_loss > 0 THEN 1 ELSE 0 END) as wins
FROM positions
WHERE user_id = ? AND status = 'closed'
GROUP BY timeframe;

-- Get positions by sector
SELECT 
    sector,
    COUNT(*) as count,
    AVG(profit_loss) as avg_profit,
    SUM(CASE WHEN profit_loss > 0 THEN 1 ELSE 0 END) as wins
FROM positions
WHERE user_id = ? AND status = 'closed'
GROUP BY sector;
```

## Soft Delete

```sql
-- Soft delete position
UPDATE positions 
SET deleted_at = NOW(), updated_at = NOW()
WHERE id = ?;

-- Get non-deleted positions
SELECT * FROM positions 
WHERE user_id = ? AND deleted_at IS NULL
ORDER BY created_at DESC;
```

## Execution Reason Queries

```sql
-- Get positions executed for specific reason
SELECT * FROM positions 
WHERE user_id = ? AND execution_reason LIKE ?
ORDER BY created_at DESC;

-- Get positions by execution date range
SELECT * FROM positions 
WHERE user_id = ? AND execution_date BETWEEN ? AND ?
ORDER BY execution_date DESC;
```

## P&L Analysis

```sql
-- Calculate win rate
SELECT 
    COUNT(CASE WHEN profit_loss > 0 THEN 1 END) as wins,
    COUNT(CASE WHEN profit_loss < 0 THEN 1 END) as losses,
    ROUND(
        (COUNT(CASE WHEN profit_loss > 0 THEN 1 END) / COUNT(*)) * 100, 2
    ) as win_rate_percent
FROM positions
WHERE user_id = ? AND status = 'closed';

-- Calculate average win and loss
SELECT 
    AVG(CASE WHEN profit_loss > 0 THEN profit_loss END) as avg_win,
    AVG(CASE WHEN profit_loss < 0 THEN profit_loss END) as avg_loss,
    AVG(profit_loss) as avg_trade
FROM positions
WHERE user_id = ? AND status = 'closed';

-- Calculate profit factor
SELECT 
    SUM(CASE WHEN profit_loss > 0 THEN profit_loss ELSE 0 END) as gross_profit,
    ABS(SUM(CASE WHEN profit_loss < 0 THEN profit_loss ELSE 0 END)) as gross_loss,
    ROUND(
        SUM(CASE WHEN profit_loss > 0 THEN profit_loss ELSE 0 END) / 
        ABS(SUM(CASE WHEN profit_loss < 0 THEN profit_loss ELSE 0 END)), 2
    ) as profit_factor
FROM positions
WHERE user_id = ? AND status = 'closed';
```
