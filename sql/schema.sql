-- AI Career Coach & CV Reviewer
-- Task 4 - Final Database Schema
-- Web Programming II
-- Database: career_coach_db

-- ==========================================
-- 1. Database
-- ==========================================

CREATE DATABASE IF NOT EXISTS career_coach_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE career_coach_db;

-- ==========================================
-- 2. Users Table
-- ==========================================

CREATE TABLE IF NOT EXISTS users (
    id INT NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    two_factor_secret VARCHAR(255) DEFAULT NULL,
    two_factor_enabled TINYINT(1) NOT NULL DEFAULT 0,
    two_factor_last_used BIGINT DEFAULT NULL,

    PRIMARY KEY (id),
    UNIQUE KEY email (email)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- 3. Analyses Table
-- ==========================================

CREATE TABLE IF NOT EXISTS analyses (
    id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    cv_text LONGTEXT NOT NULL,
    job_text LONGTEXT NOT NULL,
    match_score INT NOT NULL,
    result_json JSON NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY fk_analyses_user (user_id),

    CONSTRAINT fk_analyses_user
        FOREIGN KEY (user_id)
        REFERENCES users (id)
        ON DELETE CASCADE

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- 4. Usage Logs Table
-- ==========================================

CREATE TABLE IF NOT EXISTS usage_logs (
    id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    endpoint VARCHAR(255) NOT NULL,
    status VARCHAR(50) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    KEY fk_usage_logs_user (user_id),

    CONSTRAINT fk_usage_logs_user
        FOREIGN KEY (user_id)
        REFERENCES users (id)
        ON DELETE CASCADE

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- End of Database Schema
-- ==========================================
