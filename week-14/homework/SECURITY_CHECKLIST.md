# Security Checklist — Product Management System (`product_app`)

**Course:** INS3064 — Week 14 Homework 14  
**Student:** Nguyen Long Vu (`23070310`)

## 1. CSRF Protection
- [x] Cryptographically random per-session token generated via `bin2hex(random_bytes(32))` in `app/core/Csrf.php`.
- [x] Hidden `csrf_token` field embedded in **all** POST forms:
  - `app/views/auth/login.php`
  - `app/views/auth/register.php`
  - `app/views/user/profile.php`
  - `app/views/user/change-password.php`
  - `app/views/categories/create.php`, `edit.php`, `delete.php`
  - `app/views/products/create.php`, `edit.php`, `delete.php`
- [x] Token validated via `hash_equals()` on **every** POST request in `public/index.php` (`Csrf::enforceOnPost()`); missing/invalid tokens return **HTTP 403 Forbidden**.

## 2. XSS Prevention (Output Escaping)
- [x] All dynamic/database/user output is wrapped in `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`.
- [x] Audited view files: `layout.php`, `auth/login.php`, `auth/register.php`, `user/profile.php`, `user/change-password.php`, `categories/{index,create,edit,delete}.php`, `products/{index,create,edit,show,delete}.php`.
- [x] Escaping covers table cells, form values, attributes (`alt`, `href`), page titles, and flash/error messages.

## 3. SQL Injection Prevention
- [x] 100% of queries use PDO prepared statements with bound parameters.
- [x] `PDO::ATTR_EMULATE_PREPARES => false` set in `app/core/Database.php`.
- [x] Verified models: `UserModel.php`, `CategoryModel.php`, `ProductModel.php`.

## 4. Security Headers (`app/core/Security.php`)
- [x] `X-Content-Type-Options: nosniff`
- [x] `X-Frame-Options: DENY`
- [x] `X-XSS-Protection: 1; mode=block`
- [x] `Referrer-Policy: strict-origin-when-cross-origin`
- [x] `Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' https://cdn.jsdelivr.net`

## 5. Login Rate Limiting (`app/core/RateLimiter.php`)
- [x] Maximum **5 failed login attempts** per IP address within a **15-minute window**.
- [x] Attempts tracked in `storage/ratelimit/` (hashed IP filenames).
- [x] Lockout message displays remaining minutes to wait.
- [x] Counter resets automatically upon successful login.

## 6. File Upload Security
- [x] Extension allowlist: `jpg`, `jpeg`, `png`, `gif`.
- [x] True MIME type verified with `finfo_file()` (`image/jpeg`, `image/png`, `image/gif`).
- [x] File size strictly limited to **2 MB**.
- [x] Verified as a real image with `getimagesize()`.
- [x] Files renamed using `bin2hex(random_bytes(16))` to prevent path traversal and overwriting.
- [x] `public/uploads/.htaccess` disables PHP/script execution.

## 7. Authentication & Session Security
- [x] Passwords hashed with `password_hash($pw, PASSWORD_DEFAULT)` and verified with `password_verify()`.
- [x] `session_regenerate_id(true)` executed on every successful login and Remember Me auto-login.
- [x] Session cookies configured with `httponly` and `samesite=Lax`.
- [x] Remember-me tokens generated with `bin2hex(random_bytes(32))` and stored **SHA-256 hashed** in `users.remember_token`.

## 8. Additional Measures
- [x] Generic login errors do not disclose whether a username exists.
- [x] Database credentials isolated in `config/database.php`.
- [x] `ini_set('display_errors', '0')` prevents stack-trace/secret leakage.
