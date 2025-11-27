-- Task Management Application Database Setup
-- This file creates the database and tables required for the task management system

-- Create database
CREATE DATABASE IF NOT EXISTS task_manager;
USE task_manager;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create tasks table
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    due_date DATE,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX idx_user_id ON tasks(user_id);
CREATE INDEX idx_status ON tasks(status);
CREATE INDEX idx_due_date ON tasks(due_date);
CREATE INDEX idx_priority ON tasks(priority);

-- Insert sample data for testing (optional)
-- Sample user (password is 'password123' hashed)
INSERT INTO users (username, email, password_hash) VALUES 
('demo_user', 'demo@example.com', '$2y$10$RCA/vmw8NTBYegreBvjVjusYMgjLpKHUi61qMxGs0piMUtJWNBqD6');

-- Sample tasks for demo user
INSERT INTO tasks (user_id, title, description, due_date, status, priority) VALUES 
(1, 'Complete project proposal', 'Write and submit the project proposal for the new client', '2024-02-15', 'pending', 'high'),
(1, 'Review team performance', 'Conduct quarterly performance reviews for team members', '2024-02-20', 'pending', 'medium'),
(1, 'Update website content', 'Refresh the about page and add new testimonials', '2024-02-10', 'completed', 'low'),
(1, 'Prepare presentation', 'Create slides for the upcoming board meeting', '2024-02-25', 'pending', 'high');

