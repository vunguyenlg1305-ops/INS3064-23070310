# Product Management System (With Authentication)

**Course:** INS3064 — Week 13 Homework 13  
**Student:** Nguyen Long Vu (`23070310`)

Extends Week 12's `product_app/` with session authentication, `password_hash()` / `password_verify()`, `session_regenerate_id(true)`, secure "Remember Me" cookies (`httponly`, `samesite=Lax`, SHA-256 hashed DB token), protected routes, profile management, and password changes.

## Setup
1. Import `sql/schema.sql` into phpMyAdmin (`product_app_db`).
2. Update `config/database.php` if your MySQL credentials differ from XAMPP defaults (`root` / empty).
3. Open `http://localhost/INS3064-23070310/week-13/homework/product_app/public/index.php`.
4. Demo login: `demo` / `password123` (or register your own account).
