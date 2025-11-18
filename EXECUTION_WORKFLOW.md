# Plan Execution Workflow Implementation

## Overview
This document describes the complete workflow for executing a trading plan and creating a position with automatic backend calculations.

## Workflow Flow

### 1. User Executes Plan
- User clicks "Execute Plan" button on `/plan/:id/execute` page
- Form includes:
  - `reason_for_execution` (required) - Why the plan is being executed
  - `execution_date` (required) - Date of execution
  - Optional adjustments to entry, SL, TP, capital, risk%
  - Strategy updates and psychology metrics

### 2. Form Submission
- POST to `/plan/:id/execute` (routed to `PositionController@storeposition`)
- CSRF token verified
- Plan status checked (must be 'planned')

### 3. Backend Processing (PositionController::storeposition)
- Validates plan ownership and status
- **Backend calculates all risk matrix values** (frontend values ignored):
  - Position Size = Risk Amount / Points at Risk
  - Capital Used = Position Size × Entry Price
  - Reward-to-Risk Ratio = Points at Profit / Points at Risk
  - Estimated Profit = Position Size × Points at Profit
- Creates position record with calculated values
- Updates plan status to 'executed'
- Logs execution event with reason

### 4. Event Logging
- Event type: 'execute'
- Reason: User-provided execution reason
- Snapshot includes:
  - Execution date and time
  - User ID
  - Position ID
  - Risk matrix calculations
  - Timestamp

### 5. Redirect
- Redirects to `/position/:id` (individual position view)
- Success flash message displayed

## Database Schema

### Positions Table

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

## Key Columns

| Column | Type | Purpose |
|--------|------|---------|
| `user_id` | INT | Owner of the position |
| `plan_id` | INT | Reference to executed plan |
| `execution_reason` | TEXT | Why the plan was executed |
| `execution_date` | DATE | When the plan was executed |
| `position_size` | DECIMAL | Backend-calculated shares/units |
| `capital_used` | DECIMAL | Backend-calculated capital deployed |
| `reward_ratio` | DECIMAL | Backend-calculated R:R ratio |
| `estimated_profit` | DECIMAL | Backend-calculated potential profit |
| `exit_price` | DECIMAL | Exit price when position closed |
| `profit_loss` | DECIMAL | Actual P&L when closed |
| `status` | VARCHAR | 'open' or 'closed' |

## Files Created/Modified

### New Files
- `app/Models/Position.php` - Position model with CRUD operations
- `app/Controllers/PositionController.php` - Position controller with storeposition method

### Modified Files
- `migration/migration.sql` - Added positions table
- `config/Router.php` - Already has route: `PUT /plan/:id/execute -> PositionController@storeposition`

## Risk Matrix Calculation (Backend)

```php
$riskAmount = ($capital * $riskPercent) / 100;
$pointsAtRisk = abs($entry - $sl);
$positionSize = $riskAmount / $pointsAtRisk;
$capitalUsed = $positionSize * $entry;
$pointsAtProfit = abs($tp - $entry);
$potentialProfit = $positionSize * $pointsAtProfit;
$rewardRatio = $pointsAtProfit / $pointsAtRisk;
```

## Event Logging

Plan events are logged in `plan_events` table:
- Event type: 'execute'
- Reason: User-provided execution reason
- Snapshot: JSON with calculation details

## Security Features

- CSRF token verification
- User ownership validation
- Plan status validation (only 'planned' can be executed)
- Backend calculation (frontend values not trusted)
- Soft deletes support

## Position Status Flow

```
open (created from executed plan)
  ↓
closed (when user closes the position)
```

## Usage Example

1. User navigates to `/plan/123/execute`
2. Fills form with execution reason and optional adjustments
3. Submits form (POST to `/plan/123/execute`)
4. Backend validates and calculates all values
5. Position created with ID (e.g., 456)
6. Redirects to `/position/456`
7. User can view position details and close it later
