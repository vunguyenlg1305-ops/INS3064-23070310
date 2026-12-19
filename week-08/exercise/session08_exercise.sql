-- ============================================================================
-- INS3064 - Session 08: Midterm Review Exercise B & C (SQL & DB Design)
-- Student: Nguyen Long Vu
-- Student ID: 23070310
-- Dependencies:
--   - Exercise B runs against `shop_db` (from week-07/exercise/session07_exercise.sql).
--   - Exercise C creates its own `online_courses_db` database cleanly.
-- ============================================================================


-- ============================================================================
-- EXERCISE B: SQL REVIEW QUERIES (shop_db)
-- ============================================================================
USE shop_db;

-- B1: Customers who placed at least one order (excludes zero-order customers)
-- Expected: Emi Hoang (3), An Nguyen (2), Binh Tran (2), Chi Le (2), Dung Pham (1)
SELECT
    c.full_name,
    c.email,
    COUNT(o.id) AS order_count
FROM customers c
INNER JOIN orders o ON c.id = o.customer_id
GROUP BY c.id, c.full_name, c.email
ORDER BY order_count DESC, c.full_name;

-- B2: Monthly revenue for delivered or shipped orders only
SELECT
    DATE_FORMAT(o.order_date, '%Y-%m') AS month,
    SUM(oi.quantity * oi.unit_price) AS revenue
FROM orders o
INNER JOIN order_items oi ON o.id = oi.order_id
WHERE o.status IN ('delivered', 'shipped')
GROUP BY DATE_FORMAT(o.order_date, '%Y-%m')
ORDER BY month;

-- B3: Top 5 products by total units sold across all orders
SELECT
    p.name AS product_name,
    SUM(oi.quantity) AS total_units_sold
FROM products p
INNER JOIN order_items oi ON p.id = oi.product_id
GROUP BY p.id, p.name
ORDER BY total_units_sold DESC, p.name
LIMIT 5;


-- ============================================================================
-- EXERCISE C: DATABASE DESIGN REVIEW (BONUS - ONLINE COURSE MANAGEMENT)
-- ============================================================================
DROP DATABASE IF EXISTS online_courses_db;
CREATE DATABASE online_courses_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE online_courses_db;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'instructor') NOT NULL DEFAULT 'student',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE courses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    instructor_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (price >= 0),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_courses_instructor_id (instructor_id),
    CONSTRAINT fk_courses_instructor
        FOREIGN KEY (instructor_id) REFERENCES users(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE enrollments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    enrolled_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'completed', 'dropped') NOT NULL DEFAULT 'active',
    UNIQUE KEY uq_enrollments_student_course (student_id, course_id),
    CONSTRAINT fk_enrollments_student
        FOREIGN KEY (student_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_enrollments_course
        FOREIGN KEY (course_id) REFERENCES courses(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lessons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,
    position_order INT UNSIGNED NOT NULL CHECK (position_order >= 1),
    INDEX idx_lessons_course_id (course_id),
    CONSTRAINT fk_lessons_course
        FOREIGN KEY (course_id) REFERENCES courses(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_reviews_student_course (student_id, course_id),
    CONSTRAINT fk_reviews_student
        FOREIGN KEY (student_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_reviews_course
        FOREIGN KEY (course_id) REFERENCES courses(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data: 2 instructors, 3 students, 2 courses, 4 enrollments, 4 lessons, 3 reviews
INSERT INTO users (id, full_name, email, password_hash, role) VALUES
    (1, 'Dr. Tuan Nguyen', 'tuan@vnu.edu.vn',   '$2y$10$hash0000000000000000000000000000000000000001', 'instructor'),
    (2, 'Dr. Lan Pham',    'lan@vnu.edu.vn',    '$2y$10$hash0000000000000000000000000000000000000002', 'instructor'),
    (3, 'Nguyen Long Vu',  'longvu@vnu.edu.vn', '$2y$10$hash0000000000000000000000000000000000000003', 'student'),
    (4, 'Tran Minh Anh',   'anh@vnu.edu.vn',    '$2y$10$hash0000000000000000000000000000000000000004', 'student'),
    (5, 'Le Hoang Nam',    'nam@vnu.edu.vn',    '$2y$10$hash0000000000000000000000000000000000000005', 'student');

INSERT INTO courses (id, instructor_id, title, description, price) VALUES
    (1, 1, 'PHP & MySQL Web Development', 'Build dynamic database-driven websites from scratch.', 49.99),
    (2, 2, 'Database Design & SQL',       'Master ERD modeling, 3NF normalization, and advanced SQL.', 39.99);

INSERT INTO enrollments (student_id, course_id, status) VALUES
    (3, 1, 'active'),
    (3, 2, 'completed'),
    (4, 1, 'active'),
    (5, 2, 'active');

INSERT INTO lessons (course_id, title, content, position_order) VALUES
    (1, 'PHP Basics & Control Flow',      'Variables, data types, loops, and functions.', 1),
    (1, 'HTML Forms & Server Validation', 'Processing POST forms safely with htmlspecialchars().', 2),
    (2, 'Entity-Relationship Modeling',   'Designing entities, attributes, and cardinality.', 1),
    (2, 'Normalization (1NF to 3NF)',     'Eliminating partial and transitive dependencies.', 2);

INSERT INTO reviews (student_id, course_id, rating, comment) VALUES
    (3, 1, 5, 'Very clear explanations and practical PHP examples.'),
    (3, 2, 5, 'The 3NF normalization section made everything click.'),
    (4, 1, 4, 'Great course for beginners learning backend web dev.');

-- Verification Query 1: Students enrolled in course 1
SELECT
    c.title AS course_title,
    u.full_name AS student_name,
    e.status,
    e.enrolled_at
FROM enrollments e
INNER JOIN courses c ON e.course_id = c.id
INNER JOIN users u ON e.student_id = u.id
WHERE c.id = 1
ORDER BY u.full_name;

-- Verification Query 2: Average rating per course
SELECT
    c.title AS course_title,
    ROUND(AVG(r.rating), 2) AS avg_rating,
    COUNT(r.id) AS review_count
FROM courses c
LEFT JOIN reviews r ON c.id = r.course_id
GROUP BY c.id, c.title
ORDER BY avg_rating DESC;

-- Verification Query 3: Courses with lesson count
SELECT
    c.title AS course_title,
    u.full_name AS instructor_name,
    COUNT(l.id) AS lesson_count
FROM courses c
INNER JOIN users u ON c.instructor_id = u.id
LEFT JOIN lessons l ON c.id = l.course_id
GROUP BY c.id, c.title, u.full_name
ORDER BY c.title;
