-- Создаём БД и таблицу, если ещё не существует
CREATE DATABASE IF NOT EXISTS lab5_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab5_db;

CREATE TABLE IF NOT EXISTS volunteers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    age TINYINT UNSIGNED NOT NULL CHECK (age BETWEEN 14 AND 100),
    direction ENUM('eco','kids','elderly','events') NOT NULL,
    experience BOOLEAN NOT NULL DEFAULT FALSE,
    help_type ENUM('on-site','online') NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;