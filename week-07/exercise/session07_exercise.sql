-- ============================================================================
-- INS3064 - Session 07: Advanced SQL (In-Class Exercise)
-- Student: Nguyen Long Vu
-- Student ID: 23070310
-- Database: shop_db (created and seeded below)
-- Contents:
--   Setup: shop_db schema and sample data
--   Exercise A: 6 JOIN Queries (Required)
--   Exercise B: 5 Reporting Queries with Aggregates (Required)
--   Exercise C: 2 Complex Queries (Bonus)
-- Execution: Runs cleanly from top to bottom in phpMyAdmin (SQL tab or Import)
-- ============================================================================

-- ============================================================================
-- SETUP: shop_db WITH SAMPLE DATA
-- ============================================================================
DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    city VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATE NOT NULL,
    status ENUM('pending','shipped','delivered','cancelled') DEFAULT 'pending',
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Seed data
INSERT INTO customers (full_name, email, city) VALUES
('An Nguyen',   'an@gmail.com',    'Hanoi'),
('Binh Tran',   'binh@gmail.com',  'Hanoi'),
('Chi Le',      'chi@gmail.com',   'HCMC'),
('Dung Pham',   'dung@gmail.com',  'Da Nang'),
('Emi Hoang',   'emi@gmail.com',   'HCMC'),
('Giang Vo',    'giang@gmail.com', 'Hue');

INSERT INTO categories (name, slug) VALUES
('Electronics', 'electronics'),
('Clothing',    'clothing'),
('Books',       'books'),
('Sports',      'sports'),
('Toys',        'toys');

INSERT INTO products (category_id, name, price, stock) VALUES
(1, 'Laptop',         1200.00, 15),
(1, 'Smartphone',      800.00, 30),
(1, 'Headphones',       50.00, 100),
(2, 'T-Shirt',          15.00, 200),
(2, 'Jeans',            40.00, 80),
(2, 'Jacket',           85.00, 40),
(3, 'PHP Programming',  35.00, 50),
(3, 'MySQL Cookbook',    45.00, 30),
(4, 'Football',         25.00, 60),
(4, 'Tennis Racket',    95.00, 20);

INSERT INTO orders (customer_id, order_date, status) VALUES
(1, '2024-09-15', 'delivered'),
(1, '2024-10-01', 'delivered'),
(2, '2024-09-20', 'shipped'),
(2, '2024-11-05', 'delivered'),
(3, '2024-10-10', 'delivered'),
(3, '2024-10-25', 'pending'),
(4, '2024-11-01', 'cancelled'),
(5, '2024-11-10', 'delivered'),
(5, '2024-11-15', 'shipped'),
(5, '2024-12-01', 'pending');

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1,  1, 1, 1200.00),
(1,  3, 2,   50.00),
(2,  2, 1,  800.00),
(2,  7, 1,   35.00),
(3,  4, 3,   15.00),
(3,  8, 1,   45.00),
(4,  9, 2,   25.00),
(5,  1, 1, 1200.00),
(5,  5, 2,   40.00),
(6,  6, 1,   85.00),
(7,  9, 1,   25.00),
(8,  2, 1,  800.00),
(8, 10, 1,   95.00),
(9,  7, 2,   35.00),
(10, 3, 1,   50.00),
(10, 4, 5,   15.00);


-- ============================================================================
-- EXERCISE A: JOIN QUERIES (REQUIRED)
-- ============================================================================

-- A1: Orders with Customer Info (INNER JOIN)
SELECT
    o.id AS order_id,
    o.order_date,
    o.status,
    c.full_name,
    c.city
FROM orders o
INNER JOIN customers c ON o.customer_id = c.id
ORDER BY o.id;

-- A2: Products with Category Name (LEFT JOIN)
SELECT
    p.name AS product_name,
    p.price,
    c.name AS category_name
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
ORDER BY p.id;

-- A3: Categories with No Products (LEFT JOIN + IS NULL)
SELECT
    c.id AS category_id,
    c.name AS category_name
FROM categories c
LEFT JOIN products p ON c.id = p.category_id
WHERE p.id IS NULL;

-- A4: Order Line Items with Product and Category
SELECT
    oi.order_id,
    p.name AS product_name,
    c.name AS category_name,
    oi.quantity,
    oi.unit_price,
    (oi.quantity * oi.unit_price) AS line_total
FROM order_items oi
INNER JOIN products p ON oi.product_id = p.id
LEFT JOIN categories c ON p.category_id = c.id
ORDER BY oi.order_id, oi.id;

-- A5: Customers and Their Order Count (LEFT JOIN)
SELECT
    c.full_name,
    COUNT(o.id) AS order_count
FROM customers c
LEFT JOIN orders o ON c.id = o.customer_id
GROUP BY c.id, c.full_name
ORDER BY c.id;

-- A6: Products Never Ordered (LEFT JOIN + IS NULL)
-- Note: In the default seed data, all 10 products appear in at least one order,
-- so this query correctly returns 0 rows unless a new unordered product is added.
SELECT
    p.id AS product_id,
    p.name AS product_name,
    p.price
FROM products p
LEFT JOIN order_items oi ON p.id = oi.product_id
WHERE oi.id IS NULL;


-- ============================================================================
-- EXERCISE B: REPORTING WITH AGGREGATE FUNCTIONS (REQUIRED)
-- ============================================================================

-- B1: Revenue by Category (all orders sorted by revenue descending)
SELECT
    c.name AS category_name,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM categories c
LEFT JOIN products p ON c.id = p.category_id
LEFT JOIN order_items oi ON p.id = oi.product_id
GROUP BY c.id, c.name
ORDER BY total_revenue DESC;

-- B2: Top 5 Customers by Total Spending
SELECT
    c.full_name,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_spent,
    COUNT(DISTINCT o.id) AS order_count
FROM customers c
LEFT JOIN orders o ON c.id = o.customer_id
LEFT JOIN order_items oi ON o.id = oi.order_id
GROUP BY c.id, c.full_name
ORDER BY total_spent DESC
LIMIT 5;

-- B3: Average Order Value per Customer (derived table for per-order totals)
SELECT
    c.full_name,
    COUNT(ot.order_id) AS num_orders,
    ROUND(COALESCE(AVG(ot.order_total), 0.00), 2) AS avg_order_value
FROM customers c
LEFT JOIN (
    SELECT
        o.id AS order_id,
        o.customer_id,
        SUM(oi.quantity * oi.unit_price) AS order_total
    FROM orders o
    INNER JOIN order_items oi ON o.id = oi.order_id
    GROUP BY o.id, o.customer_id
) ot ON c.id = ot.customer_id
GROUP BY c.id, c.full_name
ORDER BY avg_order_value DESC;

-- B4: Monthly Revenue Report
SELECT
    DATE_FORMAT(o.order_date, '%Y-%m') AS month,
    SUM(oi.quantity * oi.unit_price) AS monthly_revenue
FROM orders o
INNER JOIN order_items oi ON o.id = oi.order_id
GROUP BY DATE_FORMAT(o.order_date, '%Y-%m')
ORDER BY month;

-- B5: Categories with High Average Price (HAVING AVG(price) > 50)
SELECT
    c.name AS category_name,
    ROUND(AVG(p.price), 2) AS avg_price,
    COUNT(p.id) AS product_count
FROM categories c
INNER JOIN products p ON c.id = p.category_id
GROUP BY c.id, c.name
HAVING AVG(p.price) > 50
ORDER BY avg_price DESC;


-- ============================================================================
-- EXERCISE C: COMPLEX QUERIES (BONUS)
-- ============================================================================

-- C1: Month-over-Month Revenue Growth (Window function LAG)
SELECT
    month,
    monthly_revenue,
    LAG(monthly_revenue) OVER (ORDER BY month) AS prev_month_revenue,
    ROUND(
        (monthly_revenue - LAG(monthly_revenue) OVER (ORDER BY month))
        / LAG(monthly_revenue) OVER (ORDER BY month) * 100,
        1
    ) AS growth_pct
FROM (
    SELECT
        DATE_FORMAT(o.order_date, '%Y-%m') AS month,
        SUM(oi.quantity * oi.unit_price) AS monthly_revenue
    FROM orders o
    INNER JOIN order_items oi ON o.id = oi.order_id
    GROUP BY DATE_FORMAT(o.order_date, '%Y-%m')
) monthly_totals
ORDER BY month;

-- C2: Customers Who Bought from Every Category (Relational Division)
-- Note: Includes all orders regardless of status; in the default seed data,
-- no customer has bought from all 5 categories (since 'Toys' has no products).
SELECT
    c.id AS customer_id,
    c.full_name
FROM customers c
INNER JOIN orders o ON c.id = o.customer_id
INNER JOIN order_items oi ON o.id = oi.order_id
INNER JOIN products p ON oi.product_id = p.id
WHERE p.category_id IS NOT NULL
GROUP BY c.id, c.full_name
HAVING COUNT(DISTINCT p.category_id) = (SELECT COUNT(*) FROM categories);
