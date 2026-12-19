# Exercise C — 17-Point Security Audit

**Course:** INS3064 — Week 14 Security Methods  
**Student:** Nguyen Long Vu (`23070310`)  
**Fixed Reference File:** `secure_version.php`

| # | Vulnerability Type | Exploitation Risk | Fix Applied in `secure_version.php` |
| --- | --- | --- | --- |
| 1 | CSRF — No session/CSRF tokens | Forged state-changing requests | Started hardened session + `generateCSRFToken()` / `verifyCSRF()` with `hash_equals()` |
| 2 | Info Disclosure — Raw DB error | Reveals schema/credentials | Generic message shown; details never echoed |
| 3 | SQL Injection — Search `SELECT` | Dump database via `' OR 1=1 --` | PDO prepared statement with `LIKE :search` |
| 4 | XSS — Unescaped username/email | Stored/reflected JS execution | Escaped with `e()` (`htmlspecialchars ENT_QUOTES UTF-8`) |
| 5 | SQL Injection — Login query | Auth bypass | PDO prepared statement `WHERE username = :u` |
| 6 | Insecure Auth — Plaintext password | Credential theft on breach | `password_hash()` / `password_verify()` |
| 7 | Session Fixation | Hijacked pre-auth session ID | `session_regenerate_id(true)` on login |
| 8 | Info Disclosure — Username enum | Reveals valid usernames | Generic `"Invalid username or password."` |
| 9 | SQL Injection — Bio `UPDATE` | Arbitrary DB modification | PDO prepared statement for `UPDATE` |
| 10 | CSRF — Profile update form | Silent bio takeover | Hidden CSRF field verified before updating |
| 11 | XSS — Unescaped bio output | Stored XSS on profile view | Escaped with `e()` |
| 12 | Upload — No MIME check | Upload PHP web shell | `finfo_file()` + `getimagesize()` + extension check |
| 13 | Upload — No size limit | Disk exhaustion DoS | Enforced 2 MB (`2 * 1024 * 1024`) max size |
| 14 | Upload — Public upload folder | Direct script execution | Saved in `.htaccess`-denied `secure_uploads/` |
| 15 | XSS — Unescaped filename | JS injection via filename | Escaped with `e()` + random hex stored name |
| 16 | SQLi — Unprepared `mysqli` | Query injection everywhere | Migrated all queries to PDO (`EMULATE_PREPARES => false`) |
| 17 | Missing Security Headers | Clickjacking, MIME sniffing | Sent `CSP`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy` |
