# Week 14 — Homework 14: Hardened Product Management System

## Task
Security audit and hardening of the Week 13 `product_app/` against CSRF, XSS, SQL injection, insecure file uploads, and brute-force login attacks. Full documentation is in [`SECURITY_CHECKLIST.md`](SECURITY_CHECKLIST.md).

## Key Security Additions
- `app/core/Csrf.php` — Per-session CSRF tokens verified with `hash_equals()` on **every POST request** (`403 Forbidden` if missing/invalid).
- `app/core/Security.php` — Sends `X-Content-Type-Options`, `X-Frame-Options`, `X-XSS-Protection`, `Referrer-Policy`, and `Content-Security-Policy` headers on every response.
- `app/core/RateLimiter.php` — Blocks login after **5 failed attempts within 15 minutes** per IP (`storage/ratelimit/`), showing remaining lockout minutes and resetting on success.
- `public/uploads/.htaccess` — Disables PHP/script execution inside the upload directory.
- `app/controllers/ProductController.php` — Adds `getimagesize()` verification alongside extension allowlist, `finfo_file()` MIME check, 2 MB limit, and random hex filenames.
- Every `<form method="POST">` view includes `<?= \App\Core\Csrf::field() ?>`.

## How to Run
1. Import `week-14/homework/product_app/sql/schema.sql` (if not already imported from Week 13).
2. Open `http://localhost/INS3064-23070310/week-14/homework/product_app/public/index.php`.
3. Test CSRF rejection (submit a POST form without `csrf_token` → HTTP 403), rate limiting (5 wrong logins → lockout), and inspect HTTP headers in DevTools.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W14 | Homework 14 | Hardened Product App | 23070310`)*
