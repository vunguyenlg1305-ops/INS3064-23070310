# Product Management System (Hardened Security Edition)

**Course:** INS3064 — Week 14 Homework 14  
**Student:** Nguyen Long Vu (`23070310`)

Extends Week 13's `product_app/` with full CSRF protection (`Csrf::enforceOnPost()`), HTTP security headers (`Security::sendHeaders()`), login rate limiting (5 attempts / 15 min per IP), `getimagesize()` + `finfo_file()` upload checks, `.htaccess` upload protection, and `../SECURITY_CHECKLIST.md`.

## Setup
1. Import `sql/schema.sql` into phpMyAdmin (`product_app_db`).
2. Open `http://localhost/INS3064-23070310/week-14/homework/product_app/public/index.php`.
3. Demo login: `demo` / `password123`.
