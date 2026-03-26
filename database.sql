-- ===================================================
-- DATABASE SETUP - auth_system.sql
-- PHPMyAdmin ya MySQL CLI mein run karein
-- ===================================================

-- 1. Database banao
CREATE DATABASE IF NOT EXISTS auth_system
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE auth_system;

-- 2. Users table banao
CREATE TABLE IF NOT EXISTS users (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(100)  NOT NULL,
    email        VARCHAR(150)  NOT NULL UNIQUE,
    password     VARCHAR(255)  NOT NULL,   -- bcrypt hash store hoga
    remember_token VARCHAR(100) DEFAULT NULL,
    is_verified  TINYINT(1)   DEFAULT 0,
    created_at   DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Index banao fast search ke liye
CREATE INDEX idx_email ON users(email);

-- ===================================================
-- TEST DATA (optional - delete in production!)
-- ===================================================
-- Password: Test@1234 (bcrypt hash)
INSERT INTO users (name, email, password) VALUES
(
  'Rahul Kumar',
  'rahul@example.com',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
);
-- Note: Upar ka hash = "password" hai sirf testing ke liye

-- ===================================================
-- SESSIONS TABLE (optional - PHP sessions file-based bhi ho sakti hain)
-- ===================================================
CREATE TABLE IF NOT EXISTS user_sessions (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT          NOT NULL,
    session_token VARCHAR(100) NOT NULL UNIQUE,
    expires_at   DATETIME     NOT NULL,
    created_at   DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
