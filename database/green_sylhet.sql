-- green_sylhet.sql
-- Purpose: Database schema + sample data for Green Sylhet project
-- Location: database/green_sylhet.sql

CREATE DATABASE IF NOT EXISTS green_sylhet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE green_sylhet;

-- Drop old tables first (safe to re-import)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS activity_log;
DROP TABLE IF EXISTS login_history;
DROP TABLE IF EXISTS plantation_requests;
DROP TABLE IF EXISTS trees;
DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255) DEFAULT 'default.png',
    role ENUM('user','admin') DEFAULT 'user',
    is_verified TINYINT(1) DEFAULT 0,
    verify_token VARCHAR(64) DEFAULT NULL,
    reset_token VARCHAR(64) DEFAULT NULL,
    reset_expires DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Trees table
CREATE TABLE trees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tree_name VARCHAR(100) NOT NULL,
    species VARCHAR(100) NOT NULL,
    location VARCHAR(200) NOT NULL,
    planted_date DATE NOT NULL,
    tree_image VARCHAR(255) DEFAULT 'default_tree.png',
    description TEXT,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    co2_absorbed_kg DECIMAL(10,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Plantation requests
CREATE TABLE plantation_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    area_name VARCHAR(150) NOT NULL,
    tree_count INT NOT NULL,
    reason TEXT NOT NULL,
    request_date DATE NOT NULL,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    admin_note TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Login history
CREATE TABLE login_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    login_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('success','failed') NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Password resets (extra table as per spec)
CREATE TABLE password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Activity log
CREATE TABLE activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    logged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample users (passwords: Admin@1234 and User@1234)
INSERT INTO users (full_name, username, email, phone, password, profile_image, role, is_verified, verify_token) VALUES
('Admin User', 'admin', 'admin@greensylhet.com', '01700000001',
 '$2y$10$bWAD0R9y1zxo4PHYITjQX.7sWMaOnepVx1JBAiG.HV5KjerB2.1hW',
 'default.png', 'admin', 1, NULL),
('Karim Ahmed', 'karim', 'karim@email.com', '01711111111',
 '$2y$10$xyGIrXi2YCpdqyZdBtHAre8DzxR8/w.B02KtMFgoHTpVKcl9FSvxO',
 'default.png', 'user', 1, NULL),
('Sadia Rahman', 'sadia', 'sadia@email.com', '01722222222',
 '$2y$10$xyGIrXi2YCpdqyZdBtHAre8DzxR8/w.B02KtMFgoHTpVKcl9FSvxO',
 'default.png', 'user', 1, NULL);

-- Sample trees
INSERT INTO trees (user_id, tree_name, species, location, planted_date, tree_image, description, status, co2_absorbed_kg) VALUES
(2, 'Mango Tree', 'Mangifera indica', 'Sylhet University Campus', '2025-03-15', 'default_tree.png', 'Planted near main gate', 'approved', 45.50),
(2, 'Neem Tree', 'Azadirachta indica', 'Ambarkhana Road', '2025-04-20', 'default_tree.png', 'Shade tree for community', 'pending', 30.00),
(3, 'Jackfruit Tree', 'Artocarpus heterophyllus', 'Zindabazar Area', '2025-05-01', 'default_tree.png', 'Local fruit tree plantation', 'approved', 55.00),
(3, 'Banyan Tree', 'Ficus benghalensis', 'Shahjalal Upashahar', '2025-05-10', 'default_tree.png', 'Large shade tree', 'rejected', 80.00);

-- Sample plantation requests
INSERT INTO plantation_requests (user_id, area_name, tree_count, reason, request_date, status, admin_note) VALUES
(2, 'Tilagor Hills', 50, 'Reforestation of hillside area', '2025-06-01', 'pending', NULL),
(3, 'Jaflong Riverside', 30, 'Prevent soil erosion near river', '2025-06-05', 'approved', 'Approved for next plantation drive'),
(2, 'Airport Road Median', 20, 'Urban greening project', '2025-05-20', 'rejected', 'Area under construction');

-- Sample login history
INSERT INTO login_history (user_id, ip_address, user_agent, status) VALUES
(1, '127.0.0.1', 'Mozilla/5.0', 'success'),
(2, '127.0.0.1', 'Mozilla/5.0', 'success'),
(3, '127.0.0.1', 'Mozilla/5.0', 'failed');

-- Sample activity log
INSERT INTO activity_log (user_id, action, description, ip_address) VALUES
(2, 'register', 'User registered successfully', '127.0.0.1'),
(2, 'add_tree', 'Logged new tree: Mango Tree', '127.0.0.1'),
(3, 'add_tree', 'Logged new tree: Jackfruit Tree', '127.0.0.1'),
(1, 'login', 'Admin logged in', '127.0.0.1');
