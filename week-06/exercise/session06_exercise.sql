-- ============================================================================
-- INS3064 - Session 06: Database Design (In-Class Exercise)
-- Student: Nguyen Long Vu
-- Student ID: 23070310
-- Contents:
--   Exercise A: Blog Database Design (Required)
--   Exercise B: E-commerce Database Design (Required)
--   Exercise C: Normalize This - 3NF Conversion (Bonus)
-- Execution: Runs cleanly from top to bottom in phpMyAdmin (SQL tab or Import)
-- ============================================================================


-- ============================================================================
-- EXERCISE A: BLOG DATABASE DESIGN
-- ============================================================================
-- Entities & Relationships:
--   - blog_users (1) --- (N) posts
--   - categories (1) --- (N) posts
--   - posts      (1) --- (N) comments
--   - blog_users (1) --- (N) comments
--   - posts      (M) --- (N) tags  (resolved via post_tags junction table)
-- ============================================================================

DROP DATABASE IF EXISTS ins3064_w06_blog;
CREATE DATABASE ins3064_w06_blog
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE ins3064_w06_blog;

CREATE TABLE blog_users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  email         VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE posts (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id      INT UNSIGNED NOT NULL,
  category_id  INT UNSIGNED NULL,
  title        VARCHAR(200) NOT NULL,
  slug         VARCHAR(200) NOT NULL UNIQUE,
  body         TEXT         NOT NULL,
  status       ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
  published_at DATETIME     NULL,
  created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_posts_user_id (user_id),
  INDEX idx_posts_category_id (category_id),
  INDEX idx_posts_status (status),
  CONSTRAINT fk_posts_user
    FOREIGN KEY (user_id) REFERENCES blog_users(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_posts_category
    FOREIGN KEY (category_id) REFERENCES categories(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE comments (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  post_id    INT UNSIGNED NOT NULL,
  user_id    INT UNSIGNED NOT NULL,
  body       TEXT         NOT NULL,
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_comments_post_id (post_id),
  INDEX idx_comments_user_id (user_id),
  CONSTRAINT fk_comments_post
    FOREIGN KEY (post_id) REFERENCES posts(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_comments_user
    FOREIGN KEY (user_id) REFERENCES blog_users(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tags (
  id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  slug VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE post_tags (
  post_id INT UNSIGNED NOT NULL,
  tag_id  INT UNSIGNED NOT NULL,
  PRIMARY KEY (post_id, tag_id),
  CONSTRAINT fk_post_tags_post
    FOREIGN KEY (post_id) REFERENCES posts(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_post_tags_tag
    FOREIGN KEY (tag_id) REFERENCES tags(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data for Exercise A
INSERT INTO blog_users (username, email, password_hash) VALUES
  ('longvu',  'longvu@vnu.edu.vn',  '$2y$10$examplehash0000000000000000000000000000000000000001'),
  ('minhanh', 'minhanh@vnu.edu.vn', '$2y$10$examplehash0000000000000000000000000000000000000002');

INSERT INTO categories (name, slug) VALUES
  ('Technology', 'technology'),
  ('Web Design', 'web-design');

INSERT INTO posts (user_id, category_id, title, slug, body, status, published_at) VALUES
  (1, 1, 'Getting Started with MySQL Normalization', 'getting-started-mysql-normalization',
   'Normalization helps eliminate redundant data and keeps relational databases reliable.', 'published', '2026-12-10 09:00:00'),
  (2, 2, 'Responsive Layouts in Modern CSS', 'responsive-layouts-modern-css',
   'CSS Grid and Flexbox make responsive web design much cleaner and more maintainable.', 'draft', NULL);

INSERT INTO comments (post_id, user_id, body) VALUES
  (1, 2, 'Great explanation of primary and foreign keys!'),
  (1, 1, 'Thank you! Glad it was helpful.');

INSERT INTO tags (name, slug) VALUES
  ('MySQL', 'mysql'),
  ('PHP', 'php'),
  ('Design', 'design');

INSERT INTO post_tags (post_id, tag_id) VALUES
  (1, 1),
  (1, 2),
  (2, 3);


-- ============================================================================
-- EXERCISE B: E-COMMERCE DATABASE DESIGN
-- ============================================================================
-- Entities & Relationships:
--   - customers  (1) --- (N) orders
--   - orders     (1) --- (N) order_items
--   - products   (1) --- (N) order_items
--   - categories (1) --- (N) products
--   - categories (1) --- (N) categories (self-referencing parent_id for sub-categories)
-- Note: order_items.unit_price snapshots the historical price at time of purchase.
-- ============================================================================

DROP DATABASE IF EXISTS ins3064_w06_ecommerce;
CREATE DATABASE ins3064_w06_ecommerce
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE ins3064_w06_ecommerce;

CREATE TABLE customers (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name  VARCHAR(100) NOT NULL,
  email      VARCHAR(100) NOT NULL UNIQUE,
  phone      VARCHAR(20)  NULL,
  address    VARCHAR(255) NULL,
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_customers_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name      VARCHAR(100) NOT NULL,
  parent_id INT UNSIGNED NULL,
  INDEX idx_categories_parent_id (parent_id),
  CONSTRAINT fk_categories_parent
    FOREIGN KEY (parent_id) REFERENCES categories(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id    INT UNSIGNED NULL,
  name           VARCHAR(150)  NOT NULL,
  description    TEXT          NULL,
  price          DECIMAL(10,2) NOT NULL CHECK (price >= 0),
  stock_quantity INT UNSIGNED  NOT NULL DEFAULT 0,
  created_at     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_products_category_id (category_id),
  CONSTRAINT fk_products_category
    FOREIGN KEY (category_id) REFERENCES categories(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE orders (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id  INT UNSIGNED  NOT NULL,
  status       ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
  total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (total_amount >= 0),
  created_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_orders_customer_id (customer_id),
  INDEX idx_orders_status (status),
  CONSTRAINT fk_orders_customer
    FOREIGN KEY (customer_id) REFERENCES customers(id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_items (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id   INT UNSIGNED  NOT NULL,
  product_id INT UNSIGNED  NOT NULL,
  quantity   INT UNSIGNED  NOT NULL CHECK (quantity > 0),
  unit_price DECIMAL(10,2) NOT NULL CHECK (unit_price >= 0),
  INDEX idx_order_items_order_product (order_id, product_id),
  CONSTRAINT fk_order_items_order
    FOREIGN KEY (order_id) REFERENCES orders(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_order_items_product
    FOREIGN KEY (product_id) REFERENCES products(id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data for Exercise B
INSERT INTO customers (full_name, email, phone, address) VALUES
  ('Nguyen Long Vu', 'vu.nguyen@vnu.edu.vn', '0912345678', '144 Xuan Thuy, Cau Giay, Hanoi'),
  ('Tran Thu Ha',    'ha.tran@vnu.edu.vn',   '0987654321', '12 Chua Boc, Dong Da, Hanoi');

INSERT INTO categories (id, name, parent_id) VALUES
  (1, 'Electronics', NULL),
  (2, 'Laptops',     1),
  (3, 'Accessories', 1);

INSERT INTO products (category_id, name, description, price, stock_quantity) VALUES
  (2, 'Ultrabook Pro 14',    'Lightweight 14-inch developer laptop', 1299.99, 15),
  (3, 'Wireless Mouse M1',   'Ergonomic Bluetooth optical mouse',      29.50, 80),
  (3, 'Mechanical Keyboard', 'Compact 75% tactile mechanical keyboard', 89.00, 40);

INSERT INTO orders (customer_id, status, total_amount) VALUES
  (1, 'delivered', 1329.49),
  (2, 'processing',  89.00);

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
  (1, 1, 1, 1299.99),
  (1, 2, 1,   29.50),
  (2, 3, 1,   89.00);


-- ============================================================================
-- EXERCISE C: NORMALIZE THIS (3NF BONUS)
-- ============================================================================
-- Normalization Analysis of `raw_student_courses`:
--   1. 1NF (First Normal Form):
--      Already satisfied — every cell stores a single atomic value with no
--      repeating groups.
--   2. 2NF (Second Normal Form — remove partial dependencies):
--      With composite primary key (student_id, course_code):
--        - student_name, student_email depend ONLY on student_id.
--        - course_name, instructor_name, instructor_email depend ONLY on course_code.
--        - grade, semester depend on the full key (student_id, course_code).
--      Fix: Separate into `students`, `courses`, and `enrollments`.
--   3. 3NF (Third Normal Form — remove transitive dependencies):
--      Inside `courses`, instructor_email depends on instructor_name, which
--      depends on course_code (course_code -> instructor -> instructor_email).
--      Fix: Extract `instructors` with surrogate PK `instructor_id`, and
--      reference it from `courses.instructor_id`.
-- ============================================================================

DROP DATABASE IF EXISTS ins3064_w06_university_3nf;
CREATE DATABASE ins3064_w06_university_3nf
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE ins3064_w06_university_3nf;

CREATE TABLE students (
  student_id    INT UNSIGNED PRIMARY KEY,
  student_name  VARCHAR(100) NOT NULL,
  student_email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE instructors (
  instructor_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  instructor_name  VARCHAR(100) NOT NULL,
  instructor_email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE courses (
  course_code   VARCHAR(10)  PRIMARY KEY,
  course_name   VARCHAR(100) NOT NULL,
  instructor_id INT UNSIGNED NOT NULL,
  INDEX idx_courses_instructor_id (instructor_id),
  CONSTRAINT fk_courses_instructor
    FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE enrollments (
  student_id  INT UNSIGNED NOT NULL,
  course_code VARCHAR(10)  NOT NULL,
  grade       VARCHAR(5)   NOT NULL,
  semester    VARCHAR(20)  NOT NULL,
  PRIMARY KEY (student_id, course_code),
  CONSTRAINT fk_enrollments_student
    FOREIGN KEY (student_id) REFERENCES students(student_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_enrollments_course
    FOREIGN KEY (course_code) REFERENCES courses(course_code)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Populate the normalized tables from the original 5 denormalized rows
INSERT INTO students (student_id, student_name, student_email) VALUES
  (1, 'An Nguyen', 'an@vnu.edu.vn'),
  (2, 'Binh Tran', 'binh@vnu.edu.vn'),
  (3, 'Chi Le',    'chi@vnu.edu.vn');

INSERT INTO instructors (instructor_id, instructor_name, instructor_email) VALUES
  (1, 'Dr. Tuan', 'tuan@vnu.edu.vn'),
  (2, 'Dr. Lan',  'lan@vnu.edu.vn'),
  (3, 'Dr. Hung', 'hung@vnu.edu.vn');

INSERT INTO courses (course_code, course_name, instructor_id) VALUES
  ('CS101', 'Intro to CS',    1),
  ('MA201', 'Linear Algebra', 2),
  ('PH100', 'Physics I',      3);

INSERT INTO enrollments (student_id, course_code, grade, semester) VALUES
  (1, 'CS101', 'A',  'Fall2024'),
  (1, 'MA201', 'B+', 'Fall2024'),
  (2, 'CS101', 'A-', 'Fall2024'),
  (3, 'CS101', 'B',  'Fall2024'),
  (3, 'PH100', 'A',  'Spr2025');

-- Verification query: reconstructs all 5 original rows from raw_student_courses
SELECT
  s.student_id,
  s.student_name,
  s.student_email,
  c.course_code,
  c.course_name,
  i.instructor_name,
  i.instructor_email,
  e.grade,
  e.semester
FROM enrollments e
JOIN students s    ON e.student_id = s.student_id
JOIN courses c     ON e.course_code = c.course_code
JOIN instructors i ON c.instructor_id = i.instructor_id
ORDER BY s.student_id, c.course_code;
