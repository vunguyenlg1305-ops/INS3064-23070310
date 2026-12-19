# Week 14 — Exercise 14: Security Methods

## Task
Practice defending PHP web applications against SQL injection, XSS, CSRF, insecure file uploads, and common security flaws:
- **Exercise A (Required):** `secure_app/` login & registration protected with CSRF tokens (`hash_equals()`), PDO real prepared statements, `password_hash()` / `password_verify()`, `session_regenerate_id(true)`, and `e()`.
- **Exercise B (Required):** Authenticated secure file upload (`uploads_form.php`, `uploads_handler.php`, `view_file.php`) saving to `.htaccess`-protected `secure_uploads/` with `finfo_file()`, 2 MB limit, random hex names, and DB metadata.
- **Exercise C (Bonus):** Full 17-vulnerability audit report (`security_audit.md`) and hardened implementation (`secure_version.php`).

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/INS3064-23070310/week-14/exercise/secure_app/login.php` (`config.php` auto-creates `secure_app_db` with `users` and `uploaded_files` tables).
3. Register, log in, upload an image via `uploads_form.php`, and preview it through `view_file.php?id=1`.
4. Read `secure_app/security_audit.md` and compare with `secure_app/secure_version.php`.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W14 | Exercise | Security Methods | 23070310`)*
