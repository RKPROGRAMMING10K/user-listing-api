-- User API Database Schema
-- This SQL script creates the database and users table

-- Create database
CREATE DATABASE IF NOT EXISTS user_api_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE user_api_db;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    role VARCHAR(50) NOT NULL DEFAULT 'user',
    status ENUM('active', 'inactive', 'pending') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data
INSERT INTO users (name, email, role, status) VALUES
('John Doe', 'john.doe@example.com', 'admin', 'active'),
('Jane Smith', 'jane.smith@example.com', 'user', 'active'),
('Bob Johnson', 'bob.johnson@example.com', 'moderator', 'active'),
('Alice Williams', 'alice.williams@example.com', 'user', 'inactive'),
('Charlie Brown', 'charlie.brown@example.com', 'user', 'pending'),
('Diana Prince', 'diana.prince@example.com', 'admin', 'active'),
('Eve Davis', 'eve.davis@example.com', 'user', 'active'),
('Frank Miller', 'frank.miller@example.com', 'user', 'active'),
('Grace Lee', 'grace.lee@example.com', 'moderator', 'active'),
('Henry Wilson', 'henry.wilson@example.com', 'user', 'inactive');
