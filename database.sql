-- Run this in phpMyAdmin (SQL tab).
CREATE DATABASE IF NOT EXISTS user_auth;
USE user_auth;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE,
    password_hash VARCHAR(255)
);

-- Test user: username "student", password "student123"
INSERT INTO users (username, password_hash)
VALUES ('student', '$2y$10$zYICKzxQVb8y1YzaX1mj2.TOI6Q7KaO10lg830wVswGwwuscAKg76');
