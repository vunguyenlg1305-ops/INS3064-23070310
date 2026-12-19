-- Hoang Thi Yen Nhi | Student ID 23070466
-- INS3064 | Homework 04 | University Course Registration | 2026-12-19
-- WARNING: The required reset deletes university_db. Use a clean course instance only.
SET NAMES utf8mb4;
DROP DATABASE IF EXISTS university_db;
CREATE DATABASE university_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE university_db;

-- Drop dependent tables first if the table section is run separately.
DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS instructors;
DROP TABLE IF EXISTS semesters;
DROP TABLE IF EXISTS departments;

-- Each generated key identifies one row. Required fields reject NULL.
-- Department names and short codes must each identify one department.
CREATE TABLE departments (
    department_id INT AUTO_INCREMENT PRIMARY KEY,
    department_code VARCHAR(12) NOT NULL UNIQUE,
    department_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB;

-- Term names are unique. A term must end after it starts.
CREATE TABLE semesters (
    semester_id INT AUTO_INCREMENT PRIMARY KEY,
    semester_name VARCHAR(40) NOT NULL UNIQUE,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    CHECK (end_date > start_date)
) ENGINE=InnoDB;

-- Each staff email is unique. Keep the department while staff reference it.
-- Key updates propagate so child rows stay linked to their parents.
CREATE TABLE instructors (
    instructor_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    department_id INT NOT NULL,
    CONSTRAINT fk_staff_unit FOREIGN KEY (department_id)
        REFERENCES departments(department_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Student codes and emails prevent duplicate identities.
-- Gender is limited to three choices. The four-point GPA is a prior transcript value.
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(16) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    gender ENUM('Female','Male','Other') NOT NULL,
    date_of_birth DATE NOT NULL,
    gpa DECIMAL(3,2) DEFAULT NULL CHECK (gpa BETWEEN 0.00 AND 4.00),
    department_id INT NOT NULL,
    -- A major must exist and cannot be removed while referenced.
    CONSTRAINT fk_student_major FOREIGN KEY (department_id)
        REFERENCES departments(department_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- A unique catalog code identifies each course. Credit units must be positive.
CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(15) NOT NULL UNIQUE,
    title VARCHAR(140) NOT NULL,
    credits TINYINT NOT NULL DEFAULT 3 CHECK (credits > 0),
    department_id INT NOT NULL,
    instructor_id INT NOT NULL,
    -- Both the offering department and the assigned teacher must exist.
    CONSTRAINT fk_course_owner FOREIGN KEY (department_id)
        REFERENCES departments(department_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_course_teacher FOREIGN KEY (instructor_id)
        REFERENCES instructors(instructor_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- One registration links a student, a course and a term.
CREATE TABLE enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    semester_id INT NOT NULL,
    enrolled_on DATE NOT NULL,
    -- NULL means pending. A zero is a recorded grade.
    grade DECIMAL(3,2) DEFAULT NULL CHECK (grade BETWEEN 0.00 AND 4.00),
    -- Block same-term duplicates but allow a later retake.
    CONSTRAINT uq_term_entry UNIQUE (student_id, course_id, semester_id),
    -- Protect all three parents so that registration history stays intact.
    CONSTRAINT fk_entry_student FOREIGN KEY (student_id)
        REFERENCES students(student_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_entry_course FOREIGN KEY (course_id)
        REFERENCES courses(course_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_entry_term FOREIGN KEY (semester_id)
        REFERENCES semesters(semester_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Fictional academic records. Rows are inserted in parent-first order.
INSERT INTO departments (department_code,department_name,description) VALUES
('DS','Data Science','Analytics and statistical computing'),
('SCM','Supply Chain Management','Distribution and inventory planning'),
('MKT','Marketing','Consumer research and brand strategy'),
('FIN','Finance','Financial management'),
('DES','Digital Design','Visual communication');

INSERT INTO semesters (semester_name,start_date,end_date) VALUES
('Spring 2025','2025-02-03','2025-05-30'),
('Summer 2025','2025-06-09','2025-08-08'),
('Autumn 2025','2025-09-08','2025-12-22'),
('Spring 2026','2026-02-23','2026-06-12'),
('Autumn 2026','2026-09-07','2026-12-28');

INSERT INTO instructors (full_name,email,department_id) VALUES
('Nguyen Bich Ngoc','ngoc.ds@example.edu',1),
('Vu Anh Dung','dung.scm@example.edu',2),
('Do Cam Tu','tu.mkt@example.edu',3),
('Dinh Huu Nghia','nghia.fin@example.edu',4),
('Le Kim Yen','yen.des@example.edu',5),
('Pham Thanh Phong','phong.ds@example.edu',1);

INSERT INTO students (student_code,full_name,email,gender,date_of_birth,gpa,department_id) VALUES
('DS2401','Nguyen Bao Chau','s01@example.edu','Female','2006-06-10',3.78,1),
('DS2402','Ngo Quoc Viet','s02@example.edu','Male','2006-08-21',3.42,1),
('DS2303','Bui Nhat An','s03@example.edu','Other','2005-04-07',2.95,1),
('SC2404','Cao Thu Uyen','s04@example.edu','Female','2006-03-13',3.24,2),
('MK2305','Pham Hai Dang','s05@example.edu','Male','2005-01-09',3.51,3),
('FN2406','Vo Thuy Duong','s06@example.edu','Female','2006-09-24',3.86,4),
('DE2407','Hoang Khanh Linh','s07@example.edu','Female','2006-07-17',3.18,5),
('SC2308','Nguyen Tien Dat','s08@example.edu','Male','2005-12-11',2.76,2);

INSERT INTO courses (course_code,title,credits,department_id,instructor_id) VALUES
('DS110','Introduction to Data Science',3,1,1),
('DS210','Database Systems',4,1,6),
('DS220','Data Visualization',3,1,1),
('SC130','Inventory Planning',3,2,2),
('MK140','Consumer Insights',3,3,3),
('FN150','Introduction to Finance',3,4,4),
('DE160','Visual Storytelling',2,5,5),
('SC240','Distribution Networks',4,2,2);

INSERT INTO enrollments (student_id,course_id,semester_id,enrolled_on,grade) VALUES
(1,1,1,'2025-02-03',3.75),
(2,1,1,'2025-02-04',3.25),
(3,1,1,'2025-02-05',0.00),
(4,4,1,'2025-02-03',3.50),
(1,7,2,'2025-06-09',3.50),
(5,5,2,'2025-06-10',3.75),
(3,1,3,'2025-09-08',3.00),
(6,6,3,'2025-09-09',4.00),
(7,7,3,'2025-09-10',3.25),
(8,4,3,'2025-09-08',2.75),
(1,2,4,'2026-02-23',4.00),
(2,2,4,'2026-02-24',3.50),
(4,8,4,'2026-02-24',3.25),
(5,3,4,'2026-02-25',3.50),
(1,3,5,'2026-09-07',NULL),
(8,8,5,'2026-09-08',NULL);

-- Review keys and confirm that all registrations have valid parents.
SHOW TABLES;
DESCRIBE students;
DESCRIBE enrollments;
SELECT s.full_name, c.title, t.semester_name, e.grade
FROM enrollments e
JOIN students s ON s.student_id = e.student_id
JOIN courses c ON c.course_id = e.course_id
JOIN semesters t ON t.semester_id = e.semester_id
ORDER BY e.enrollment_id;
