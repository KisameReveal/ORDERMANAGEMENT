-- ==========================================================
-- ORDER MANAGEMENT SYSTEM DATABASE
-- Compatible with XAMPP (MySQL / MariaDB)
-- ==========================================================

-- Disable foreign key checks temporarily (so drops won’t fail)
SET FOREIGN_KEY_CHECKS = 0;

-- Create database
CREATE DATABASE IF NOT EXISTS oms CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE oms;

-- ==========================================================
-- DROP OLD TABLES IF THEY EXIST
-- ==========================================================
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

-- ==========================================================
-- USERS TABLE
-- ==========================================================
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('superadmin','admin') NOT NULL DEFAULT 'admin',
  is_suspended TINYINT(1) DEFAULT 0,
  date_added DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ==========================================================
-- PRODUCTS TABLE
-- ==========================================================
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255),
  added_by INT,
  date_added DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE SET NULL
);

-- ==========================================================
-- ORDERS TABLE
-- ==========================================================
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  total DECIMAL(12,2) NOT NULL,
  created_by INT,
  date_created DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- ==========================================================
-- ORDER ITEMS TABLE
-- ==========================================================
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  product_id INT,
  product_name VARCHAR(255),
  qty INT,
  price DECIMAL(10,2),
  subtotal DECIMAL(12,2),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- ==========================================================
-- DEFAULT USER ACCOUNTS
-- ==========================================================

-- Superadmin (username: superadmin / password: superpass)
INSERT INTO users (username, password, role, is_suspended)
VALUES ('superadmin', '$2y$10$L0U6oXoK1D1hcHcHaKxxaOc0BQ31fZuhbk1O9KMb5gyp7tH8iZwTq', 'superadmin', 0);

-- Admin (username: kym / password: kym123)
INSERT INTO users (username, password, role, is_suspended)
VALUES ('kym', '$2y$10$9JcoI9BQJxHJSxHMe4pHje4wxmSkHwWJyyPjU5KSH6gJmNVW1UptK', 'admin', 0);

-- ==========================================================
-- SAMPLE PRODUCTS
-- ==========================================================
INSERT INTO products (name, price, image, added_by)
VALUES 
('Burger', 60.00, 'assets/img/burger.jpg', 2),
('Kwek-Kwek', 25.00, 'assets/img/kwek.jpg', 2),
('Fishball', 20.00, 'assets/img/fishball.jpg', 2),
('Kikiam', 20.00, 'assets/img/kikiam.jpg', 2),
('Fries', 45.00, 'assets/img/fries.jpg', 2),
('Hotdog', 35.00, 'assets/img/hotdog.jpg', 2);

-- ==========================================================
-- SAMPLE ORDERS (optional demo)
-- ==========================================================
INSERT INTO orders (total, created_by, date_created)
VALUES 
(150.00, 2, NOW() - INTERVAL 1 DAY),
(95.00, 2, NOW() - INTERVAL 2 DAY),
(200.00, 2, NOW());

-- Sample order items for the last order
INSERT INTO order_items (order_id, product_id, product_name, qty, price, subtotal)
VALUES
(LAST_INSERT_ID(), 1, 'Burger', 2, 60.00, 120.00),
(LAST_INSERT_ID(), 4, 'Kikiam', 4, 20.00, 80.00);

-- ==========================================================
-- END OF FILE
-- ==========================================================
