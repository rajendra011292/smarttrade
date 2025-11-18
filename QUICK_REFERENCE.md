# Quick Reference - Plan Execution Feature

## 🚀 Quick Start

### 1. Database Setup
```sql
-- Run this SQL to create positions table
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

### 2. Files Created
- ✅ `app/Models/Position.php`
- ✅ `app/Controllers/PositionController.php`
- ✅ `migration/migration.sql` (updated)

### 3. Test It
1. Create plan at `/plan/create`
2. Execute plan at `/plan/:id/execute`
3. View position at `/position/:id`

## 📊 Key Columns

| Column | Type | Purpose |
|--------|------|---------|
| `execution_reason` | TEXT | **Why plan was executed** |
| `execution_date` | DATE | **When plan was executed** |
| `position_size` | DECIMAL | Backend-calculated shares |
| `capital_used` | DECIMAL | Backend-calculated capital |
| `reward_ratio` | DECIMAL | Backend-calculated R:R |
| `estimated_profit` | DECIMAL | Backend-calculated profit |
| `status` | VARCHAR | 'open' or 'closed' |
| `profit_loss` | DECIMAL | Actual P&L when closed |

## 🔄 Workflow

```
/plan/:id/execute (GET)
    ↓
User fills form with reason
    ↓
POST to /plan/:id/execute (PUT)
    ↓
PositionController::storeposition()
    ↓
✓ Validate plan & user
✓ Calculate risk matrix
✓ Create position
✓ Update plan status
✓ Log event
    ↓
Redirect to /position/:id
```

## 💾 Insert Position Query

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

## 🔍 Useful Queries

### Get User's Open Positions
```sql
SELECT * FROM positions 
WHERE user_id = ? AND status = 'open'
ORDER BY created_at DESC;
```

### Get Position with Plan
```sql
SELECT p.*, pl.status as plan_status
FROM positions p
LEFT JOIN plans pl ON p.plan_id = pl.id
WHERE p.id = ?;
```

### Get Position Statistics
```sql
SELECT 
    COUNT(*) as total,
    COUNT(CASE WHEN status = 'open' THEN 1 END) as open,
    COUNT(CASE WHEN status = 'closed' THEN 1 END) as closed,
    SUM(CASE WHEN status = 'closed' THEN profit_loss END) as total_profit
FROM positions WHERE user_id = ?;
```

### Get Positions by Execution Reason
```sql
SELECT * FROM positions 
WHERE user_id = ? AND execution_reason LIKE ?
ORDER BY execution_date DESC;
```

## 🧮 Risk Calculation

```php
$riskAmount = ($capital * $riskPercent) / 100;
$pointsAtRisk = abs($entry - $sl);
$positionSize = $riskAmount / $pointsAtRisk;
$capitalUsed = $positionSize * $entry;
$pointsAtProfit = abs($tp - $entry);
$potentialProfit = $positionSize * $pointsAtProfit;
$rewardRatio = $pointsAtProfit / $pointsAtRisk;
```

## 📝 Example

```
Entry: 100, SL: 95, TP: 110
Capital: 10,000, Risk: 2%

Risk Amount = 200
Points at Risk = 5
Position Size = 40
Capital Used = 4,000
Reward Ratio = 2.0
Estimated Profit = 400
```

## 🔐 Security Checklist

- ✅ CSRF token verification
- ✅ User ownership validation
- ✅ Plan status validation (must be 'planned')
- ✅ Backend calculation (frontend ignored)
- ✅ Prepared statements (SQL injection safe)
- ✅ Foreign key constraints

## 📚 Documentation Files

| File | Content |
|------|---------|
| `README_EXECUTION.md` | Complete overview |
| `EXECUTION_WORKFLOW.md` | Detailed workflow |
| `SQL_QUERIES.md` | 50+ SQL examples |
| `POSITIONS_TABLE_REFERENCE.md` | Table reference |
| `SETUP_CHECKLIST.md` | Setup steps |
| `IMPLEMENTATION_SUMMARY.md` | Implementation details |
| `QUICK_REFERENCE.md` | This file |

## 🎯 What Gets Logged

### In `positions` table:
- `execution_reason` - User's reason for execution
- `execution_date` - Date of execution

### In `plan_events` table:
- `event_type` = 'execute'
- `reason` = User's execution reason
- `snapshot` = JSON with:
  - Risk matrix calculations
  - Position ID
  - Execution timestamp
  - User ID

### In `plans` table:
- `status` = 'executed'
- `updated_at` = Current timestamp

## ✨ Features

✅ Execution reason logging
✅ Plan status update
✅ Position creation
✅ Backend calculations
✅ Event logging
✅ Redirect to position view
✅ CSRF protection
✅ User validation
✅ Soft deletes
✅ Performance indexes

## 🚨 Common Issues

| Issue | Solution |
|-------|----------|
| 404 Error | Check route in Router.php line 59 |
| Class Not Found | Verify Position.php and PositionController.php exist |
| CSRF Error | Ensure form has `_token` input |
| Plan Not Found | Verify plan ID and user ownership |
| Position Not Created | Check database table exists and user ID is valid |

## 📞 Need Help?

1. **Workflow** → `EXECUTION_WORKFLOW.md`
2. **SQL** → `SQL_QUERIES.md`
3. **Setup** → `SETUP_CHECKLIST.md`
4. **Table** → `POSITIONS_TABLE_REFERENCE.md`
5. **Overview** → `README_EXECUTION.md`

---

**Status**: ✅ Complete and Ready to Use
**Last Updated**: 2024
**Version**: 1.0
