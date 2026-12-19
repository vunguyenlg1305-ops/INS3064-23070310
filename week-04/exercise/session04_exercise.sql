-- Hoang Thi Yen Nhi | 23070466 | INS3064 Exercise 04 | 2026-12-19
-- Import once on a clean lab server. Sections A, B and C are independent.
SET NAMES utf8mb4;

-- A. A class may have several students. Removing it keeps student records.
CREATE DATABASE student_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_management;

CREATE TABLE classes (
    class_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE,
    department VARCHAR(90) NOT NULL,
    intake_year SMALLINT NOT NULL CHECK (intake_year >= 2000)
) ENGINE=InnoDB;

CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(15) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(15),
    gender ENUM('Female','Male','Other') NOT NULL,
    class_id INT DEFAULT NULL,
    gpa DECIMAL(3,2) CHECK (gpa BETWEEN 0 AND 4),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_class_roster FOREIGN KEY (class_id) REFERENCES classes(class_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO classes (name,department,intake_year) VALUES
('UX-26A','Digital Design',2026), ('LOG-25B','Logistics',2025);
INSERT INTO students (student_code,name,email,phone,gender,class_id,gpa) VALUES
('UX001','Phan Minh Anh','ux1@example.org','0001000011','Female',1,3.72),
('UX002','Vu Duc Kien','ux2@example.org','0001000012','Male',1,2.89),
('LG001','Dao Quynh Chi','lg1@example.org','0001000013','Female',2,3.48),
('LG002','Dinh Gia Phuc','lg2@example.org','0001000014','Male',2,3.26),
('LG003','Ly An Binh','lg3@example.org','0001000015','Other',2,3.91);

DESCRIBE classes;
DESCRIBE students;
SELECT c.name, COUNT(s.student_id) AS roster_size
FROM classes c LEFT JOIN students s ON s.class_id = c.class_id
GROUP BY c.class_id, c.name ORDER BY c.class_id;

-- B. Art supply shop. Prices are in VND. Unlisted items keep their history.
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(60) NOT NULL UNIQUE,
    description TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(110) NOT NULL,
    category_id INT NOT NULL,
    price DECIMAL(10,2) NOT NULL CHECK (price >= 0),
    stock_qty INT NOT NULL DEFAULT 0 CHECK (stock_qty >= 0),
    is_active TINYINT(1) NOT NULL DEFAULT 1 CHECK (is_active IN (0,1)),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_art_category FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (category_name,description) VALUES
('Paper','Sheets and pads'),('Paint','Watercolors and acrylics'),
('Brushes','Round and flat brushes'),('Drawing','Dry drawing media');
INSERT INTO products (sku,name,category_id,price,stock_qty,is_active) VALUES
('PA10','A4 watercolor pad',1,98000,21,1),('PA20','Kraft sheets',1,34000,12,1),
('CO10','Watercolor set',2,196000,7,1),('CO20','Acrylic white',2,72000,16,1),
('BR10','Round brush 4',3,29000,31,1),('BR20','Flat brush 8',3,45000,0,0),
('DR10','Charcoal stick',4,16000,20,1),('DR20','Graphite set',4,65000,8,1);
DESCRIBE categories;
DESCRIBE products;
SELECT c.category_name, p.name, p.price, p.stock_qty, p.is_active
FROM categories c JOIN products p ON p.category_id = c.category_id ORDER BY p.product_id;

-- C. A loan records one book and one reader. Preserve both parent records.
CREATE DATABASE library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;
CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    isbn CHAR(13) NOT NULL UNIQUE,
    title VARCHAR(160) NOT NULL,
    author VARCHAR(100) NOT NULL,
    total_copies INT NOT NULL DEFAULT 1 CHECK (total_copies >= 1),
    available_copies INT NOT NULL DEFAULT 1,
    CHECK (available_copies BETWEEN 0 AND total_copies)
) ENGINE=InnoDB;
CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    joined_on DATE NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1 CHECK (is_active IN (0,1))
) ENGINE=InnoDB;
CREATE TABLE borrowings (
    borrowing_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    member_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    status ENUM('borrowed','returned','overdue') NOT NULL DEFAULT 'borrowed',
    CHECK (due_date > borrow_date),
    CHECK (return_date IS NULL OR return_date >= borrow_date),
    CHECK ((status = 'returned') = (return_date IS NOT NULL)),
    CONSTRAINT fk_loan_title FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_loan_reader FOREIGN KEY (member_id) REFERENCES members(member_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Fictional catalog and loan snapshot for 19 December 2026.
INSERT INTO books (isbn,title,author,total_copies,available_copies) VALUES
('9780000000019','A Field Guide to Color','Hanh Le',2,1),
('9780000000026','Designing a Reading Room','Nhat Dao',3,2),
('9780000000033','Letters from the Red River','Anh Ngo',4,4),
('9780000000040','Pencil Studies','Tuan Ly',2,2),
('9780000000057','Everyday Maps','Lan Bui',1,0);
INSERT INTO members (name,email,joined_on) VALUES
('Van Giang','giang@example.com','2026-03-04'),
('Thien Long','long@example.com','2026-04-12'),
('Nhu Y','y@example.com','2026-07-01');
INSERT INTO borrowings (book_id,member_id,borrow_date,due_date,return_date,status) VALUES
(1,1,'2026-10-02','2026-10-16','2026-10-14','returned'),
(3,2,'2026-11-03','2026-11-17','2026-11-16','returned'),
(2,3,'2026-11-26','2026-12-10',NULL,'overdue'),
(1,2,'2026-12-12','2026-12-26',NULL,'borrowed'),
(5,1,'2026-12-16','2026-12-30',NULL,'borrowed');
DESCRIBE books;
DESCRIBE members;
DESCRIBE borrowings;
SELECT m.name, b.title, l.status, l.due_date, l.return_date
FROM borrowings l JOIN books b ON b.book_id = l.book_id
JOIN members m ON m.member_id = l.member_id ORDER BY l.borrowing_id;
