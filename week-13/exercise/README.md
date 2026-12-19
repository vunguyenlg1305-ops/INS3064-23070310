# Week 13 — Exercise 13: Authentication, Remember Me & RBAC

## Task
Build a complete PHP authentication system (`auth_app/`) covering:
- **Exercise A (Required):** Registration (`password_hash`), Login (`password_verify`), session state (`user_id`, `username`, `role`), protected `dashboard.php`, and `logout.php`.
- **Exercise B (Required):** "Remember Me" cookie using `bin2hex(random_bytes(32))`, SHA-256 hashed tokens in `remember_tokens`, `httponly`/`samesite=Lax` flags, automatic login with token rotation, and DB/cookie cleanup on logout.
- **Exercise C (Bonus):** Role-Based Access Control (`requireRole('admin')`), `admin_dashboard.php` user management & role switcher, and `unauthorized.php` (403 page).

## Default Seed Accounts
| Username | Password | Role |
| --- | --- | --- |
| `admin` | `admin123` | `admin` |
| `student` | `student123` | `user` |

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/INS3064-23070310/week-13/exercise/auth_app/login.php` (`config.php` auto-creates and seeds `auth_app_db`).
3. Log in as `admin` / `admin123` to access the Admin Panel, or as `student` / `student123` and test accessing `admin_dashboard.php` (redirects to `unauthorized.php`).
4. Check "Remember Me", close/reopen session, and confirm auto-login works.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W13 | Exercise | Sessions Cookies and RBAC | 23070310`)*
