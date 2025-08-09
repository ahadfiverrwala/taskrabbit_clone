-- TaskRabbit Clone Database Setup
-- This file contains all table creation queries for the TaskRabbit application

-- Create database (uncomment if needed)
-- CREATE DATABASE taskrabbit_db;
-- USE taskrabbit_db;

-- 1. Users Table
-- Stores both regular users and workers
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'worker') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Tasks Table
-- Stores all posted tasks with their details
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    budget DECIMAL(10,2) NOT NULL,
    deadline DATE NOT NULL,
    location VARCHAR(255) NOT NULL,
    category ENUM('Cleaning', 'Delivery', 'Repair') NOT NULL,
    status ENUM('Pending', 'In Progress', 'Completed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. Applications Table
-- Stores worker applications for tasks
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    worker_id INT NOT NULL,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (worker_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (task_id, worker_id)
);

-- Insert sample data (optional)
-- Sample Users
INSERT INTO users (name, email, password, role) VALUES
('John Doe', 'john@example.com', 'password123', 'user'),
('Jane Smith', 'jane@example.com', 'password123', 'worker'),
('Mike Johnson', 'mike@example.com', 'password123', 'user'),
('Sarah Wilson', 'sarah@example.com', 'password123', 'worker');

-- Sample Tasks
INSERT INTO tasks (user_id, title, description, budget, deadline, location, category, status) VALUES
(1, 'House Cleaning', 'Need deep cleaning for 3 bedroom house', 150.00, '2024-02-15', 'Downtown', 'Cleaning', 'Pending'),
(3, 'Furniture Assembly', 'IKEA furniture assembly required', 80.00, '2024-02-20', 'Suburb Area', 'Repair', 'Pending'),
(1, 'Package Delivery', 'Deliver documents to office', 25.00, '2024-02-10', 'City Center', 'Delivery', 'In Progress'),

-- Additional 10 Fake Tasks for Testing
(1, 'Kitchen Deep Clean', 'Complete kitchen cleaning including appliances and cabinets', 120.00, '2024-02-25', 'North Side', 'Cleaning', 'Pending'),
(3, 'Grocery Delivery', 'Pick up groceries from supermarket and deliver to home', 35.00, '2024-02-18', 'Mall Area', 'Delivery', 'Pending'),
(1, 'TV Wall Mount', 'Mount 55 inch TV on living room wall', 75.00, '2024-02-22', 'Residential Area', 'Repair', 'Pending'),
(3, 'Office Cleaning', 'Clean small office space - 2 rooms', 90.00, '2024-02-28', 'Business District', 'Cleaning', 'Pending'),
(1, 'Food Delivery', 'Deliver home-cooked meal to elderly person', 20.00, '2024-02-16', 'West Town', 'Delivery', 'Pending'),
(3, 'Computer Repair', 'Fix laptop screen and keyboard issues', 100.00, '2024-03-01', 'Tech Hub', 'Repair', 'Pending'),
(1, 'Bathroom Cleaning', 'Deep clean 2 bathrooms with tile scrubbing', 80.00, '2024-02-19', 'Uptown', 'Cleaning', 'Pending'),
(3, 'Document Delivery', 'Deliver important contracts to law firm', 45.00, '2024-02-17', 'Legal District', 'Delivery', 'Pending'),
(1, 'Plumbing Fix', 'Fix leaky faucet and replace bathroom tiles', 130.00, '2024-02-24', 'Suburb Hills', 'Repair', 'Pending'),
(3, 'Car Cleaning', 'Wash and detail SUV inside and outside', 60.00, '2024-02-21', 'Parking Lot', 'Cleaning', 'Pending');

-- Sample Applications
INSERT INTO applications (task_id, worker_id, status) VALUES
(1, 2, 'pending'),
(2, 4, 'pending'),
(3, 2, 'accepted');

-- Indexes for better performance
CREATE INDEX idx_tasks_user_id ON tasks(user_id);
CREATE INDEX idx_tasks_category ON tasks(category);
CREATE INDEX idx_tasks_status ON tasks(status);
CREATE INDEX idx_applications_task_id ON applications(task_id);
CREATE INDEX idx_applications_worker_id ON applications(worker_id);
CREATE INDEX idx_users_email ON users(email);
