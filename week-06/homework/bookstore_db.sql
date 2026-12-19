-- ============================================================================
-- INS3064 - Session 06: Homework 06 - Online Bookstore Database Design
-- Student: Nguyen Long Vu
-- Student ID: 23070310
-- Database: bookstore_db (InnoDB, utf8mb4, 3NF)
-- Execution: Runs cleanly from top to bottom in phpMyAdmin (SQL tab or Import)
-- ============================================================================

/*
===============================================================================
NORMALIZATION EXPLANATION (1NF -> 2NF -> 3NF)
===============================================================================
1. First Normal Form (1NF - Atomic Values & No Repeating Groups):
   - Every column stores a single, indivisible value.
   - A book can have multiple authors and multiple categories; instead of storing
     comma-separated lists in `books`, those multi-valued attributes are moved
     into junction tables (`book_authors` and `book_categories`).
   - An order can contain multiple books; instead of repeating columns
     (book_1, qty_1, book_2, qty_2), line items are stored as separate rows in
     `order_items`.

2. Second Normal Form (2NF - No Partial Dependencies):
   - All core entity tables (`authors`, `publishers`, `categories`, `books`,
     `customers`, `orders`, `order_items`, `reviews`) use a single-column
     surrogate primary key, so no partial dependency is possible.
   - In the composite-key junction tables:
     * `book_authors (book_id, author_id)`: `author_order` depends on the full
       composite key (a specific author's position on a specific book).
     * `book_categories (book_id, category_id)`: contains only the composite PK.

3. Third Normal Form (3NF - No Transitive Dependencies):
   - Every non-key attribute depends ONLY on its table's primary key:
     * Publisher details (`address`, `website`, `email`) depend on `publisher_id`,
       not on `book_id` -> separated into `publishers`.
     * Customer profile data (`full_name`, `email`, `phone`) depend on
       `customer_id`, not on `order_id` or `review_id` -> separated into `customers`.
     * Book details (`title`, `isbn`, `price`) depend on `book_id`, not on
       `order_item_id` or `review_id` -> stored once in `books`.
   - Historical snapshots (`order_items.unit_price`, `orders.shipping_address`)
     are preserved intentionally because catalog prices and customer addresses
     can change after an order is placed.
===============================================================================
*/

DROP DATABASE IF EXISTS bookstore_db;
CREATE DATABASE bookstore_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE bookstore_db;

-- ----------------------------------------------------------------------------
-- 1. authors
-- ----------------------------------------------------------------------------
CREATE TABLE authors (
  author_id   INT UNSIGNED      AUTO_INCREMENT PRIMARY KEY,
  full_name   VARCHAR(120)      NOT NULL,
  biography   TEXT              NULL,
  nationality VARCHAR(60)       NULL,
  birth_year  SMALLINT UNSIGNED NULL,
  created_at  DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_authors_full_name (full_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. publishers
-- ----------------------------------------------------------------------------
CREATE TABLE publishers (
  publisher_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(150) NOT NULL UNIQUE,
  address      VARCHAR(255) NULL,
  website      VARCHAR(200) NULL,
  email        VARCHAR(100) NULL UNIQUE,
  created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. categories (supports sub-genres via self-referencing parent_id)
-- ----------------------------------------------------------------------------
CREATE TABLE categories (
  category_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL UNIQUE,
  description TEXT         NULL,
  parent_id   INT UNSIGNED NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_categories_parent_id (parent_id),
  CONSTRAINT fk_categories_parent
    FOREIGN KEY (parent_id) REFERENCES categories(category_id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. books
-- ----------------------------------------------------------------------------
CREATE TABLE books (
  book_id          INT UNSIGNED      AUTO_INCREMENT PRIMARY KEY,
  publisher_id     INT UNSIGNED      NOT NULL,
  title            VARCHAR(200)      NOT NULL,
  isbn             VARCHAR(20)       NOT NULL UNIQUE,
  price            DECIMAL(10,2)     NOT NULL CHECK (price > 0),
  stock_quantity   INT UNSIGNED      NOT NULL DEFAULT 0 CHECK (stock_quantity >= 0),
  publication_date DATE              NULL,
  pages            SMALLINT UNSIGNED NULL CHECK (pages > 0),
  description      TEXT              NULL,
  created_at       DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_books_publisher_id (publisher_id),
  INDEX idx_books_title (title),
  CONSTRAINT fk_books_publisher
    FOREIGN KEY (publisher_id) REFERENCES publishers(publisher_id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. book_authors (M:N junction between books and authors)
-- ----------------------------------------------------------------------------
CREATE TABLE book_authors (
  book_id      INT UNSIGNED     NOT NULL,
  author_id    INT UNSIGNED     NOT NULL,
  author_order TINYINT UNSIGNED NOT NULL DEFAULT 1 CHECK (author_order >= 1),
  PRIMARY KEY (book_id, author_id),
  INDEX idx_book_authors_author_id (author_id),
  CONSTRAINT fk_book_authors_book
    FOREIGN KEY (book_id) REFERENCES books(book_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_book_authors_author
    FOREIGN KEY (author_id) REFERENCES authors(author_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. book_categories (M:N junction between books and categories)
-- ----------------------------------------------------------------------------
CREATE TABLE book_categories (
  book_id     INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (book_id, category_id),
  INDEX idx_book_categories_category_id (category_id),
  CONSTRAINT fk_book_categories_book
    FOREIGN KEY (book_id) REFERENCES books(book_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_book_categories_category
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. customers
-- ----------------------------------------------------------------------------
CREATE TABLE customers (
  customer_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(120) NOT NULL,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone         VARCHAR(25)  NULL,
  address       VARCHAR(255) NULL,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_customers_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. orders
-- ----------------------------------------------------------------------------
CREATE TABLE orders (
  order_id         INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
  customer_id      INT UNSIGNED  NOT NULL,
  order_date       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status           ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
  total_amount     DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (total_amount >= 0),
  shipping_address VARCHAR(255)  NOT NULL,
  INDEX idx_orders_customer_id (customer_id),
  INDEX idx_orders_status (status),
  INDEX idx_orders_order_date (order_date),
  CONSTRAINT fk_orders_customer
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. order_items
-- ----------------------------------------------------------------------------
CREATE TABLE order_items (
  order_item_id INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
  order_id      INT UNSIGNED  NOT NULL,
  book_id       INT UNSIGNED  NOT NULL,
  quantity      INT UNSIGNED  NOT NULL CHECK (quantity > 0),
  unit_price    DECIMAL(10,2) NOT NULL CHECK (unit_price > 0),
  subtotal      DECIMAL(10,2) NOT NULL CHECK (subtotal >= 0),
  INDEX idx_order_items_order_book (order_id, book_id),
  CONSTRAINT fk_order_items_order
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_order_items_book
    FOREIGN KEY (book_id) REFERENCES books(book_id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 10. reviews
-- ----------------------------------------------------------------------------
CREATE TABLE reviews (
  review_id   INT UNSIGNED     AUTO_INCREMENT PRIMARY KEY,
  book_id     INT UNSIGNED     NOT NULL,
  customer_id INT UNSIGNED     NOT NULL,
  rating      TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
  comment     TEXT             NULL,
  review_date DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_reviews_book_customer (book_id, customer_id),
  INDEX idx_reviews_book_id (book_id),
  INDEX idx_reviews_customer_id (customer_id),
  CONSTRAINT fk_reviews_book
    FOREIGN KEY (book_id) REFERENCES books(book_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_reviews_customer
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================================
-- SAMPLE DATA INSERTION
-- Meets & exceeds requirements:
--   - 6 authors, 4 publishers, 6 categories (with parent/sub-categories)
--   - 10 books (with multi-author & multi-category M:N links)
--   - 5 customers, 6 orders, 14 order items, 10 reviews
-- ============================================================================

-- 1. Authors (6)
INSERT INTO authors (author_id, full_name, biography, nationality, birth_year) VALUES
  (1, 'Martin Kleppmann',    'Researcher and author specializing in distributed systems and data engineering.', 'German',     1981),
  (2, 'Robert C. Martin',    'Software engineer and author known for Clean Code and Agile software practices.', 'American',   1952),
  (3, 'Andrew Hunt',         'Co-author of The Pragmatic Programmer and co-founder of the Agile Manifesto.',    'American',   1964),
  (4, 'David Thomas',        'Co-author of The Pragmatic Programmer and publisher at Pragmatic Bookshelf.',     'British',    1956),
  (5, 'Jon Duckett',         'Web designer and author of bestselling visual guides to HTML, CSS, and JS.',      'British',    1976),
  (6, 'Haruki Murakami',     'Acclaimed contemporary novelist blending surrealism with everyday life.',         'Japanese',   1949);

-- 2. Publishers (4)
INSERT INTO publishers (publisher_id, name, address, website, email) VALUES
  (1, 'O''Reilly Media',       '1005 Gravenstein Hwy N, Sebastopol, CA, USA', 'https://www.oreilly.com',        'contact@oreilly.com'),
  (2, 'Pearson Education',     '80 Strand, London, United Kingdom',           'https://www.pearson.com',        'support@pearson.com'),
  (3, 'John Wiley & Sons',     '111 River Street, Hoboken, NJ, USA',          'https://www.wiley.com',          'info@wiley.com'),
  (4, 'Vintage International', '1745 Broadway, New York, NY, USA',            'https://www.penguinrandomhouse.com', 'readers@vintage.com');

-- 3. Categories (6 — includes top-level and sub-categories)
INSERT INTO categories (category_id, name, description, parent_id) VALUES
  (1, 'Technology',           'Books on computing, software, and engineering.',                 NULL),
  (2, 'Software Engineering', 'Architecture, clean code, and software craftsmanship.',          1),
  (3, 'Databases',            'Relational design, SQL, and data-intensive applications.',       1),
  (4, 'Web Development',      'Front-end and back-end web design, HTML, CSS, JS, and PHP.',     1),
  (5, 'Fiction',              'Literary fiction, novels, and short story collections.',         NULL),
  (6, 'Contemporary Novels',  'Modern fiction from international authors.',                     5);

-- 4. Books (10)
INSERT INTO books (book_id, publisher_id, title, isbn, price, stock_quantity, publication_date, pages, description) VALUES
  (1,  1, 'Designing Data-Intensive Applications',  '978-1449373320', 49.99, 25, '2017-03-16', 616, 'The big ideas behind reliable, scalable, and maintainable data systems.'),
  (2,  2, 'Clean Code',                             '978-0132350884', 39.50, 40, '2008-08-01', 464, 'A handbook of agile software craftsmanship with practical refactoring examples.'),
  (3,  2, 'Clean Architecture',                     '978-0134494166', 42.00, 30, '2017-09-20', 432, 'A craftsman guide to software structure and modular system design.'),
  (4,  2, 'The Pragmatic Programmer (20th Anniv.)', '978-0135957059', 45.00, 35, '2019-09-13', 352, 'Your journey to mastery in modern software engineering.'),
  (5,  3, 'HTML and CSS: Design and Build Websites','978-1118008188', 29.99, 50, '2011-11-08', 490, 'Full-color visual introduction to HTML5 and CSS3 for web designers.'),
  (6,  3, 'JavaScript and jQuery',                  '978-1118531648', 34.99, 28, '2014-06-30', 640, 'Interactive front-end web development explained visually.'),
  (7,  3, 'PHP & MySQL: Server-side Web Dev',       '978-1119149224', 38.00, 22, '2022-04-19', 672, 'Build database-driven websites using modern PHP and MySQL.'),
  (8,  4, 'Kafka on the Shore',                     '978-1400079278', 16.95, 60, '2006-01-03', 467, 'A metaphysical coming-of-age novel set in contemporary Japan.'),
  (9,  4, 'Norwegian Wood',                         '978-0375704024', 15.50, 55, '2000-09-12', 296, 'A nostalgic story of loss, memory, and young adulthood in 1960s Tokyo.'),
  (10, 1, 'Database Internals',                     '978-1492040347', 52.00, 18, '2019-10-08', 376, 'A deep dive into how distributed data systems and storage engines work.');

-- 5. Book-Authors (M:N — Book 4 has 2 co-authors; authors write multiple books)
INSERT INTO book_authors (book_id, author_id, author_order) VALUES
  (1,  1, 1),
  (2,  2, 1),
  (3,  2, 1),
  (4,  3, 1),
  (4,  4, 2),
  (5,  5, 1),
  (6,  5, 1),
  (7,  5, 1),
  (8,  6, 1),
  (9,  6, 1),
  (10, 1, 1);

-- 6. Book-Categories (M:N — several books belong to multiple categories)
INSERT INTO book_categories (book_id, category_id) VALUES
  (1,  1), (1,  3), (1,  2),
  (2,  1), (2,  2),
  (3,  1), (3,  2),
  (4,  1), (4,  2),
  (5,  1), (5,  4),
  (6,  1), (6,  4),
  (7,  1), (7,  3), (7,  4),
  (8,  5), (8,  6),
  (9,  5), (9,  6),
  (10, 1), (10, 3);

-- 7. Customers (5)
INSERT INTO customers (customer_id, full_name, email, password_hash, phone, address) VALUES
  (1, 'Nguyen Long Vu',  'longvu@vnu.edu.vn',   '$2y$10$hashcustomer0000000000000000000000000000000000001', '0912345678', '144 Xuan Thuy, Cau Giay, Hanoi'),
  (2, 'Tran Minh Anh',   'minhanh@vnu.edu.vn',  '$2y$10$hashcustomer0000000000000000000000000000000000002', '0987654321', '25 Lang Ha, Dong Da, Hanoi'),
  (3, 'Le Hoang Nam',    'hoangnam@vnu.edu.vn', '$2y$10$hashcustomer0000000000000000000000000000000000003', '0901122334', '88 Tran Duy Hung, Cau Giay, Hanoi'),
  (4, 'Pham Thu Trang',  'thutrang@vnu.edu.vn', '$2y$10$hashcustomer0000000000000000000000000000000000004', '0934567890', '19 Nguyen Trai, Thanh Xuan, Hanoi'),
  (5, 'Do Quang Huy',    'quanghuy@vnu.edu.vn', '$2y$10$hashcustomer0000000000000000000000000000000000005', '0976543210', '52 Kim Ma, Ba Dinh, Hanoi');

-- 8. Orders (6)
INSERT INTO orders (order_id, customer_id, order_date, status, total_amount, shipping_address) VALUES
  (1, 1, '2026-11-20 10:15:00', 'delivered',  117.98, '144 Xuan Thuy, Cau Giay, Hanoi'),
  (2, 2, '2026-11-25 14:30:00', 'delivered',   84.50, '25 Lang Ha, Dong Da, Hanoi'),
  (3, 3, '2026-12-01 09:45:00', 'shipped',    102.98, '88 Tran Duy Hung, Cau Giay, Hanoi'),
  (4, 4, '2026-12-05 16:20:00', 'processing',  74.45, '19 Nguyen Trai, Thanh Xuan, Hanoi'),
  (5, 5, '2026-12-10 11:05:00', 'pending',     97.00, '52 Kim Ma, Ba Dinh, Hanoi'),
  (6, 1, '2026-12-14 19:50:00', 'cancelled',   32.45, '144 Xuan Thuy, Cau Giay, Hanoi');

-- 9. Order Items (14 items across 6 orders)
INSERT INTO order_items (order_id, book_id, quantity, unit_price, subtotal) VALUES
  -- Order 1: 49.99 + (29.99 * 1) + 38.00 = 117.98
  (1, 1,  1, 49.99, 49.99),
  (1, 5,  1, 29.99, 29.99),
  (1, 7,  1, 38.00, 38.00),
  -- Order 2: 39.50 + 45.00 = 84.50
  (2, 2,  1, 39.50, 39.50),
  (2, 4,  1, 45.00, 45.00),
  -- Order 3: 34.99 + (29.99 * 1) + 38.00 = 102.98
  (3, 6,  1, 34.99, 34.99),
  (3, 5,  1, 29.99, 29.99),
  (3, 7,  1, 38.00, 38.00),
  -- Order 4: 42.00 + 16.95 + 15.50 = 74.45
  (4, 3,  1, 42.00, 42.00),
  (4, 8,  1, 16.95, 16.95),
  (4, 9,  1, 15.50, 15.50),
  -- Order 5: 45.00 + 52.00 = 97.00
  (5, 4,  1, 45.00, 45.00),
  (5, 10, 1, 52.00, 52.00),
  -- Order 6: 16.95 + 15.50 = 32.45
  (6, 8,  1, 16.95, 16.95),
  (6, 9,  1, 15.50, 15.50);

-- Keep orders.total_amount strictly synchronized with SUM(order_items.subtotal)
UPDATE orders o
JOIN (
  SELECT order_id, SUM(subtotal) AS calc_total
  FROM order_items
  GROUP BY order_id
) oi ON o.order_id = oi.order_id
SET o.total_amount = oi.calc_total;

-- 10. Reviews (10)
INSERT INTO reviews (book_id, customer_id, rating, comment, review_date) VALUES
  (1,  1, 5, 'Essential reading for understanding how modern databases work under the hood.', '2026-11-24 18:00:00'),
  (5,  1, 5, 'Beautiful layout and very easy to follow for HTML and CSS fundamentals.',         '2026-11-25 10:10:00'),
  (7,  1, 4, 'Great bridge between PHP and MySQL with clear real-world examples.',             '2026-11-28 21:15:00'),
  (2,  2, 5, 'Changed how I name variables and structure functions in every project.',         '2026-11-30 09:20:00'),
  (4,  2, 5, 'Timeless advice for software developers at any stage of their career.',          '2026-12-02 15:40:00'),
  (6,  3, 4, 'Clear visual explanations of DOM manipulation and JavaScript events.',           '2026-12-06 13:05:00'),
  (7,  3, 5, 'Helped me tremendously with my university web development coursework.',           '2026-12-07 20:30:00'),
  (8,  4, 5, 'Mesmerizing storytelling with unforgettable characters and atmosphere.',         '2026-12-09 22:00:00'),
  (9,  4, 4, 'Deeply emotional and reflective novel; loved the pacing.',                       '2026-12-11 11:25:00'),
  (10, 5, 5, 'Super thorough deep dive into B-trees, LSM-trees, and storage engines.',         '2026-12-13 17:45:00');


-- ============================================================================
-- VERIFICATION QUERIES
-- ============================================================================
SELECT 'authors'         AS table_name, COUNT(*) AS row_count FROM authors
UNION ALL SELECT 'publishers',      COUNT(*) FROM publishers
UNION ALL SELECT 'categories',      COUNT(*) FROM categories
UNION ALL SELECT 'books',           COUNT(*) FROM books
UNION ALL SELECT 'book_authors',    COUNT(*) FROM book_authors
UNION ALL SELECT 'book_categories', COUNT(*) FROM book_categories
UNION ALL SELECT 'customers',       COUNT(*) FROM customers
UNION ALL SELECT 'orders',          COUNT(*) FROM orders
UNION ALL SELECT 'order_items',     COUNT(*) FROM order_items
UNION ALL SELECT 'reviews',         COUNT(*) FROM reviews;
