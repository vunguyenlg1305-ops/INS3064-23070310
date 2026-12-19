-- ============================================================================
-- INS3064 - Session 10: Homework 10 - Contact Manager Setup
-- Student: Nguyen Long Vu (23070310)
-- ============================================================================

DROP DATABASE IF EXISTS contact_manager;
CREATE DATABASE contact_manager
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE contact_manager;

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE,
    phone VARCHAR(20),
    group_name VARCHAR(50) DEFAULT 'General',
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO contacts (name, email, phone, group_name, notes) VALUES
('Nguyen Long Vu',  'longvu@vnu.edu.vn',   '0912345678', 'Work',    'Course classmate and project partner.'),
('Tran Minh Anh',   'minhanh@vnu.edu.vn',  '0987654321', 'Friends', 'Met during orientation week.'),
('Le Hoang Nam',    'hoangnam@vnu.edu.vn', '0901122334', 'Work',    'Study group lead for database design.'),
('Pham Thu Trang',  'thutrang@vnu.edu.vn', '0934567890', 'Family',  'Sister — living in Hanoi.'),
('Do Quang Huy',    'quanghuy@vnu.edu.vn', '0976543210', 'Friends', 'Weekend badminton club organizer.'),
('Vu Thi Mai',      'maivu@vnu.edu.vn',    '0945678901', 'General', 'Academic advisor contact.');
