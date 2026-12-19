-- ============================================================================
-- INS3064 - Session 13: Homework 13 - Product App Schema (with Users/Auth)
-- Student: Nguyen Long Vu (23070310)
-- ============================================================================

DROP DATABASE IF EXISTS product_app_db;
CREATE DATABASE product_app_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE product_app_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Demo User: username = demo, password = password123
INSERT INTO users (username, email, password) VALUES
('demo', 'demo@vnu.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample Categories (5)
INSERT INTO categories (id, name, description) VALUES
(1, 'Electronics', 'Laptops, monitors, audio devices, and peripherals.'),
(2, 'Books',       'Programming, database design, and web development books.'),
(3, 'Accessories', 'Backpacks, hubs, cables, and everyday carry items.'),
(4, 'Furniture',   'Ergonomic desks, chairs, and office lighting.'),
(5, 'Stationery',  'Notebooks, pens, and study supplies.');

-- Sample Products (15 — demonstrates 2 pages at 10 products per page)
INSERT INTO products (name, description, price, category_id) VALUES
('Ultrabook Pro 14',       '14-inch developer laptop with 16GB RAM and 512GB SSD.', 1199.99, 1),
('Monitor 27-inch 4K',     'IPS matte display ideal for coding and design.',         349.99, 1),
('Mechanical Keyboard',    'Compact 75% tactile mechanical keyboard.',                89.00, 1),
('Wireless Mouse M1',      'Ergonomic Bluetooth optical mouse.',                      29.50, 1),
('Webcam Full HD',         '1080p USB webcam with noise-cancelling mic.',             59.99, 1),
('Noise-Cancel Headset',   'Over-ear wireless headphones for focused study.',        159.00, 1),
('PHP & MySQL Book',       'Complete guide to server-side web development.',          39.99, 2),
('SQL Cookbook',           'Practical SQL queries and reporting patterns.',           49.99, 2),
('JavaScript Guide',       'Modern ES6+ JavaScript fundamentals and DOM.',            34.99, 2),
('Laptop Backpack 15.6"',  'Water-resistant commuter backpack with padded sleeve.',   49.00, 3),
('USB-C Docking Hub',      '8-in-1 hub with HDMI 4K, Ethernet, and PD charging.',     45.00, 3),
('Standing Desk Electric', 'Height-adjustable desk with dual quiet motors.',         399.99, 4),
('Ergonomic Mesh Chair',   'Breathable lumbar support office chair.',                249.99, 4),
('LED Desk Lamp',          'Dimmable desk lamp with warm and cool modes.',            34.00, 4),
('Dotted Notebook A5',     'Hardcover dot-grid journal for wireframing and notes.',   12.50, 5);
