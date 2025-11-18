# Positions Table - Complete Reference

## Table Structure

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

## Column Definitions

### Identification Columns
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT | Unique position identifier (auto-increment) |
| `user_id` | INT | Owner of the position (FK to users) |
| `plan_id` | INT | Reference to executed plan (FK to plans) |

### Trading Parameters (Copied from Plan)
| Column | Type | Description |
|--------|------|-------------|
| `symbol` | VARCHAR(20) | Stock/instrument symbol (e.g., AAPL, RELIANCE) |
| `sector` | VARCHAR(100) | Industry sector (e.g., IT, Banking, Pharma) |
| `timeframe` | VARCHAR(20) | Trading timeframe (e.g., 1h, 4h, daily) |
| `market_conditions` | TEXT | Market conditions at execution |
| `setup_id` | INT | Reference to trading setup (FK to setups) |

### Entry Details
| Column | Type | Description |
|--------|------|-------------|
| `entry_price` | DECIMAL(15,2) | Entry price (user input or adjusted) |
| `stop_loss` | DECIMAL(15,2) | Stop loss price (user input or adjusted) |
| `take_profit` | DECIMAL(15,2) | Take profit price (user input or adjusted) |
| `capital` | DECIMAL(15,2) | Capital allocated (user input or adjusted) |
| `risk_percent` | DECIMAL(10,2) | Risk percentage (user input or adjusted) |

### Backend-Calculated Values (NOT User Input)
| Column | Type | Formula | Description |
|--------|------|---------|-------------|
| `position_size` | DECIMAL(15,2) | Risk Amount / Points at Risk | Number of shares/units |
| `capital_used` | DECIMAL(15,2) | Position Size × Entry Price | Capital deployed |
| `reward_ratio` | DECIMAL(10,2) | Points at Profit / Points at Risk | R:R ratio |
| `estimated_profit` | DECIMAL(15,2) | Position Size × Points at Profit | Potential profit |

**Calculation Example:**
```
Entry: 100, SL: 95, TP: 110, Capital: 10000, Risk: 2%

Risk Amount = 10000 × 0.02 = 200
Points at Risk = |100 - 95| = 5
Position Size = 200 / 5 = 40 shares
Capital Used = 40 × 100 = 4000
Points at Profit = |110 - 100| = 10
Reward Ratio = 10 / 5 = 2.0
Estimated Profit = 40 × 10 = 400
```

### Strategy & Psychology (Copied from Plan)
| Column | Type | Description |
|--------|------|-------------|
| `market_bias` | VARCHAR(20) | Market bias (bullish/bearish/neutral) |
| `plan_note` | TEXT | Trading plan notes |
| `entry_strategy` | TEXT | Entry strategy description |
| `exit_strategy` | TEXT | Exit strategy description |
| `confidence_level` | INT | Confidence 1-5 |
| `emotion` | INT | Emotion 1-5 (Fearful→Greedy) |

### Execution Details (Logged from Form)
| Column | Type | Description |
|--------|------|-------------|
| `execution_reason` | TEXT | **Why the plan was executed** |
| `execution_date` | DATE | **When the plan was executed** |

### Exit Details (Filled when Position Closed)
| Column | Type | Description |
|--------|------|-------------|
| `exit_price` | DECIMAL(15,2) | Exit price (NULL until closed) |
| `exit_date` | DATE | Exit date (NULL until closed) |
| `exit_reason` | TEXT | Reason for exit (NULL until closed) |

### Performance Metrics (Calculated on Close)
| Column | Type | Formula | Description |
|--------|------|---------|-------------|
| `profit_loss` | DECIMAL(15,2) | (Exit Price - Entry Price) × Position Size | Actual P&L |
| `profit_loss_percent` | DECIMAL(10,2) | ((Exit Price - Entry) / Entry) × 100 | P&L percentage |

### Status & Timestamps
| Column | Type | Values | Description |
|--------|------|--------|-------------|
| `status` | VARCHAR(50) | 'open', 'closed' | Position status |
| `created_at` | TIMESTAMP | Auto | When position was created |
| `updated_at` | TIMESTAMP | Auto | Last update timestamp |
| `deleted_at` | TIMESTAMP | NULL | Soft delete timestamp |

## Indexes

| Index | Columns | Purpose |
|-------|---------|---------|
| `PRIMARY` | id | Primary key |
| `idx_user_status` | user_id, status | Fast filtering by user and status |
| `idx_symbol` | symbol | Fast filtering by symbol |
| `idx_created_at` | created_at | Fast sorting by date |
| `idx_status` | status | Fast filtering by status |
| `idx_plan_id` | plan_id | Fast lookup by plan |
| `idx_user_created` | user_id, created_at | Fast user-specific date queries |

## Foreign Keys

| FK | References | On Delete | Purpose |
|----|------------|-----------|---------|
| `user_id` | users(id) | CASCADE | Maintain referential integrity |
| `plan_id` | plans(id) | SET NULL | Allow orphaned positions if plan deleted |
| `setup_id` | setups(id) | SET NULL | Allow positions without setup |

## Data Flow

### On Position Creation (from executed plan)
```
Plan Data → Position Data
- symbol → symbol
- sector → sector
- timeframe → timeframe
- market_conditions → market_conditions
- setup_id → setup_id
- entry_price → entry_price
- stop_loss → stop_loss
- take_profit → take_profit
- capital → capital
- risk_percent → risk_percent
- market_bias → market_bias
- plan_note → plan_note
- entry_strategy → entry_strategy
- exit_strategy → exit_strategy
- confidence_level → confidence_level
- emotion → emotion

Form Input → Position Data
- reason_for_execution → execution_reason
- execution_date → execution_date
- user_id → user_id
- plan_id → plan_id

Backend Calculation → Position Data
- position_size (calculated)
- capital_used (calculated)
- reward_ratio (calculated)
- estimated_profit (calculated)

Auto Values → Position Data
- status = 'open'
- created_at = NOW()
- updated_at = NOW()
```

### On Position Close
```
Form Input → Position Update
- exit_price → exit_price
- exit_date → exit_date
- exit_reason → exit_reason

Backend Calculation → Position Update
- profit_loss = (exit_price - entry_price) × position_size
- profit_loss_percent = ((exit_price - entry_price) / entry_price) × 100

Auto Values → Position Update
- status = 'closed'
- updated_at = NOW()
```

## Common Queries

### Get All Open Positions for User
```sql
SELECT * FROM positions 
WHERE user_id = ? AND status = 'open'
ORDER BY created_at DESC;
```

### Get All Closed Positions for User
```sql
SELECT * FROM positions 
WHERE user_id = ? AND status = 'closed'
ORDER BY created_at DESC;
```

### Get Position with Plan Details
```sql
SELECT 
    p.*,
    pl.status as plan_status,
    pl.created_at as plan_created_at
FROM positions p
LEFT JOIN plans pl ON p.plan_id = pl.id
WHERE p.id = ?;
```

### Get Position Statistics
```sql
SELECT 
    COUNT(*) as total_positions,
    COUNT(CASE WHEN status = 'open' THEN 1 END) as open_positions,
    COUNT(CASE WHEN status = 'closed' THEN 1 END) as closed_positions,
    SUM(CASE WHEN status = 'closed' THEN profit_loss END) as total_profit,
    COUNT(CASE WHEN status = 'closed' AND profit_loss > 0 THEN 1 END) as winning_trades,
    COUNT(CASE WHEN status = 'closed' AND profit_loss < 0 THEN 1 END) as losing_trades
FROM positions
WHERE user_id = ?;
```

### Get Positions by Execution Reason
```sql
SELECT * FROM positions 
WHERE user_id = ? AND execution_reason LIKE ?
ORDER BY execution_date DESC;
```

### Get Positions by Execution Date Range
```sql
SELECT * FROM positions 
WHERE user_id = ? AND execution_date BETWEEN ? AND ?
ORDER BY execution_date DESC;
```

## Status Values

| Status | Description | Transitions |
|--------|-------------|-------------|
| `open` | Position is active | → closed |
| `closed` | Position is closed | (terminal state) |

## Sample Data

```sql
INSERT INTO positions (
    user_id, plan_id, symbol, sector, timeframe, market_conditions, setup_id,
    entry_price, stop_loss, take_profit, capital, risk_percent,
    position_size, capital_used, reward_ratio, estimated_profit,
    market_bias, plan_note, entry_strategy, exit_strategy,
    confidence_level, emotion, execution_reason, execution_date,
    status, created_at, updated_at
) VALUES (
    1, 5, 'RELIANCE', 'Energy', 'daily', 'Bullish trend', 2,
    2500.00, 2400.00, 2700.00, 50000.00, 2.00,
    20.00, 50000.00, 4.00, 4000.00,
    'bullish', 'Strong support at 2400', 'Break above 2500', 'Target 2700',
    4, 3, 'Breakout confirmed with volume', '2024-01-15',
    'open', NOW(), NOW()
);
```

## Constraints & Validation

- `user_id` - NOT NULL, must exist in users table
- `plan_id` - Can be NULL (orphaned positions allowed)
- `symbol` - NOT NULL, max 20 chars
- `entry_price` - NOT NULL, must be > 0
- `stop_loss` - NOT NULL, must be > 0
- `take_profit` - NOT NULL, must be > 0
- `capital` - NOT NULL, must be > 0
- `risk_percent` - NOT NULL, must be 0.1-5
- `position_size` - NOT NULL, calculated value
- `capital_used` - NOT NULL, calculated value
- `reward_ratio` - NOT NULL, calculated value
- `estimated_profit` - NOT NULL, calculated value
- `execution_reason` - NOT NULL, text
- `execution_date` - NOT NULL, date
- `status` - NOT NULL, default 'open'

## Performance Considerations

- Indexes on frequently queried columns
- Composite index for user + status queries
- Foreign keys for data integrity
- Soft deletes for data retention
- DECIMAL for financial precision
- Timestamps for audit trail
