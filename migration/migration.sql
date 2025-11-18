-- =================================================================
-- SmartTrade Database Migrations
-- =================================================================

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    theme VARCHAR(10) DEFAULT 'light',
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Plans Table
CREATE TABLE IF NOT EXISTS plans (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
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
    position_size DECIMAL(15, 2),
    capital_used DECIMAL(15, 2),
    reward_ratio DECIMAL(10, 2),
    estimated_profit DECIMAL(15, 2),
    market_bias VARCHAR(20),
    plan_note TEXT,
    entry_strategy TEXT,
    exit_strategy TEXT,
    confidence_level INT,
    emotion INT,
    status VARCHAR(50) DEFAULT 'planned',
    snapshots JSON,
    executed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (setup_id) REFERENCES setups(id) ON DELETE SET NULL,
    INDEX idx_user_status (user_id, status),
    INDEX idx_symbol (symbol),
    INDEX idx_created_at (created_at),
    INDEX idx_status (status),
    INDEX idx_user_created (user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Plan Events Table
CREATE TABLE IF NOT EXISTS plan_events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    plan_id INT NOT NULL,
    event_type VARCHAR(50) NOT NULL,
    reason TEXT,
    snapshot JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (plan_id) REFERENCES plans(id) ON DELETE CASCADE,
    INDEX idx_plan_id (plan_id),
    INDEX idx_event_type (event_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Positions Table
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

-- Indexes for optimal performance
CREATE INDEX idx_plans_user_status ON plans(user_id, status);
CREATE INDEX idx_plans_symbol_date ON plans(symbol, created_at);
CREATE INDEX idx_plans_bias ON plans(market_bias);
CREATE INDEX idx_plans_confidence ON plans(confidence_level);
CREATE INDEX idx_plan_events_plan ON plan_events(plan_id);
CREATE INDEX idx_plan_events_type ON plan_events(event_type);
CREATE INDEX idx_positions_user_status ON positions(user_id, status);
CREATE INDEX idx_positions_symbol_date ON positions(symbol, created_at);
CREATE INDEX idx_positions_plan ON positions(plan_id);