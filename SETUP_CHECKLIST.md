# Setup Checklist for Plan Execution Feature

## Database Setup

### Step 1: Run Migration
Execute the SQL from `migration/migration.sql` to create the `positions` table:

```bash
# Using MySQL CLI
mysql -u root -p smarttrade < migration/migration.sql

# Or copy-paste the positions table creation SQL into your database tool
```

**Key SQL:**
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

## Code Files

### ✅ Files Created
- [x] `app/Models/Position.php` - Position model
- [x] `app/Controllers/PositionController.php` - Position controller
- [x] `migration/migration.sql` - Updated with positions table

### ✅ Files Already Configured
- [x] `config/Router.php` - Route already exists: `PUT /plan/:id/execute -> PositionController@storeposition`
- [x] `views/plan/execute.php` - Form already configured with correct action and method

## Verification Steps

### Step 1: Verify Database Table
```sql
-- Check if positions table exists
SHOW TABLES LIKE 'positions';

-- Check table structure
DESCRIBE positions;

-- Verify indexes
SHOW INDEX FROM positions;
```

### Step 2: Verify Files Exist
```bash
# Check if files were created
ls -la app/Models/Position.php
ls -la app/Controllers/PositionController.php
```

### Step 3: Test the Workflow

1. **Create a Plan**
   - Navigate to `/plan/create`
   - Fill in all required fields
   - Submit to create plan
   - Note the plan ID (e.g., 1)

2. **Execute the Plan**
   - Navigate to `/plan/1/execute`
   - Fill in "Reason for Execution" (required)
   - Optionally adjust entry, SL, TP, capital, risk%
   - Click "Execute Plan"

3. **Verify Execution**
   - Check you're redirected to `/position/:id`
   - Verify success flash message appears
   - Check database:
     ```sql
     -- Verify position was created
     SELECT * FROM positions WHERE plan_id = 1;
     
     -- Verify plan status was updated
     SELECT id, status FROM plans WHERE id = 1;
     
     -- Verify event was logged
     SELECT * FROM plan_events WHERE plan_id = 1 AND event_type = 'execute';
     ```

### Step 4: Verify Data Integrity

```sql
-- Check position data
SELECT 
    id, user_id, plan_id, symbol, 
    entry_price, stop_loss, take_profit,
    position_size, capital_used, reward_ratio, estimated_profit,
    execution_reason, execution_date, status
FROM positions 
WHERE id = 1;

-- Verify calculations are correct
-- Example: If entry=100, SL=95, TP=110, capital=10000, risk=2%
-- Risk amount = 10000 * 0.02 = 200
-- Points at risk = 100 - 95 = 5
-- Position size = 200 / 5 = 40
-- Capital used = 40 * 100 = 4000
-- Points at profit = 110 - 100 = 10
-- Reward ratio = 10 / 5 = 2.0
-- Estimated profit = 40 * 10 = 400
```

## Common Issues & Solutions

### Issue: 404 Error on Execute
**Solution:** Verify route in `config/Router.php` line 59:
```php
$this->put('/plan/:id/execute', 'PositionController@storeposition');
```

### Issue: Class Not Found Error
**Solution:** Verify files exist:
- `app/Models/Position.php`
- `app/Controllers/PositionController.php`

### Issue: CSRF Token Error
**Solution:** Ensure form includes CSRF token:
```html
<input type="hidden" name="_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
```

### Issue: Plan Not Found
**Solution:** Verify:
1. Plan ID is correct
2. User owns the plan
3. Plan status is 'planned'

### Issue: Position Not Created
**Solution:** Check:
1. Database table exists
2. Foreign keys are correct
3. User ID is valid
4. All required fields are provided

## Performance Optimization

The positions table includes indexes for common queries:
- `idx_user_status` - Fast filtering by user and status
- `idx_symbol` - Fast filtering by symbol
- `idx_created_at` - Fast sorting by date
- `idx_plan_id` - Fast lookup by plan

## Security Checklist

- [x] CSRF token verification
- [x] User ownership validation
- [x] Plan status validation
- [x] Backend calculation (frontend values ignored)
- [x] Input validation
- [x] SQL injection prevention (prepared statements)
- [x] Foreign key constraints

## Documentation Files

- **EXECUTION_WORKFLOW.md** - Detailed workflow explanation
- **SQL_QUERIES.md** - Comprehensive SQL query reference
- **IMPLEMENTATION_SUMMARY.md** - Implementation overview
- **SETUP_CHECKLIST.md** - This file

## Next Steps (Optional)

### Create Position Views
1. `views/position/index.php` - List all positions
2. `views/position/show.php` - View single position
3. `views/position/edit.php` - Edit position

### Add Features
1. Partial close functionality
2. Position adjustments (SL/TP changes)
3. Position notes/updates
4. Performance analytics

### Add Tests
1. Unit tests for Position model
2. Integration tests for PositionController
3. Workflow tests for plan execution

## Support

For issues or questions:
1. Check the documentation files
2. Review SQL_QUERIES.md for database queries
3. Check IMPLEMENTATION_SUMMARY.md for overview
4. Review EXECUTION_WORKFLOW.md for workflow details
