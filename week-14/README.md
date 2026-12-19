# Week 14 — Security Methods (SQL Injection, XSS, CSRF)

Nguyen Long Vu · 23070310 · INS3064

| Assignment | Source | Demo |
| --- | --- | --- |
| Exercise 14 | [Secure App (`secure_app/` — CSRF, Uploads & 17-Point Security Audit)](exercise/) | *(Add YouTube URL after recording OBS demo)* |
| Homework 14 | [Hardened Product App (`product_app/`) + `SECURITY_CHECKLIST.md`](homework/) | *(Add YouTube URL after recording OBS demo)* |

## Three takeaways

1. Defense in depth requires prepared statements (`ATTR_EMULATE_PREPARES => false`) against SQL injection, context-aware `htmlspecialchars()` against XSS, and `hash_equals()` CSRF tokens verified on every POST request.
2. Secure uploads combine extension allowlists, `finfo_file()` MIME checks, `getimagesize()` verification, randomized filenames, size limits, and `.htaccess` protection blocking direct script execution.
3. HTTP security headers (`CSP`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`) and login rate limiting (5 failures / 15 min per IP) shut down entire classes of web attacks.
