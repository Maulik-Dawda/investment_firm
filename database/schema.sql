-- SQLite Database Schema for Investment Firm Virtual Office

CREATE TABLE IF NOT EXISTS employees (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    title VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL, -- CEO, BOSS, TEAM_HEAD, MACRO_ANALYST, COMPANY_ANALYST
    level INTEGER NOT NULL,    -- 4=Maulik, 3=Boss, 2=TeamHead, 1=Analyst
    assigned_target VARCHAR(100) NOT NULL, -- e.g. RELIANCE.NS, US_MARKET, TEAM_CLUSTER_1
    status VARCHAR(50) DEFAULT 'ACTIVE',  -- ACTIVE, ANALYZING, TRANSMITTING, IDLE
    avatar_icon VARCHAR(50) DEFAULT 'fa-user-tie',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS hierarchy (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    parent_id INTEGER NOT NULL,
    child_id INTEGER NOT NULL,
    FOREIGN KEY(parent_id) REFERENCES employees(id),
    FOREIGN KEY(child_id) REFERENCES employees(id)
);

CREATE TABLE IF NOT EXISTS companies (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    symbol VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(150) NOT NULL,
    sector VARCHAR(100) NOT NULL,
    price REAL NOT NULL,
    change_pct REAL NOT NULL,
    rsi REAL DEFAULT 50.0,
    macd REAL DEFAULT 0.0,
    pe_ratio REAL DEFAULT 20.0,
    roce REAL DEFAULT 18.0,
    sentiment_score REAL DEFAULT 0.5,
    source_screener TEXT,
    source_tradingview TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS reports_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    employee_id INTEGER NOT NULL,
    level INTEGER NOT NULL,
    summary TEXT NOT NULL,
    technical_score REAL DEFAULT 0.0,
    ml_score REAL DEFAULT 0.0,
    payload_json TEXT,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(employee_id) REFERENCES employees(id)
);

CREATE TABLE IF NOT EXISTS stock_tips (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    stock_symbol VARCHAR(50) NOT NULL,
    company_name VARCHAR(150) NOT NULL,
    action VARCHAR(20) NOT NULL, -- BUY, ACCUMULATE, STRONG_BUY
    buy_price REAL NOT NULL,
    target_price REAL NOT NULL,
    stop_loss REAL NOT NULL,
    expected_return_pct REAL NOT NULL,
    holding_period VARCHAR(50) NOT NULL, -- e.g. 5 Days, 2 Weeks, Intraday
    win_probability REAL NOT NULL, -- e.g. 0.965 (96.5%)
    rationale TEXT NOT NULL,
    deep_learning_vector TEXT,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) DEFAULT 'OPEN' -- OPEN, HIT_TARGET, STOPPED_OUT
);
