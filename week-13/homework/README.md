# Week 13 — Homework 13: Product App with Authentication

## Task
Extend Homework 12's `product_app/` with a complete authentication system using PHP sessions, secure password hashing, "Remember Me" cookies, protected routes, user profile editing, and change-password functionality.

## What Was Added / Updated
- `sql/schema.sql` — Added `users` table (`id`, `username`, `email`, `password`, `remember_token`, `created_at`) plus seeded account (`demo` / `password123`).
- `app/core/Auth.php` — `login()`, `logout()`, `check()`, `user()`, `rememberMe()`, `validateRememberMe()`, `requireLogin()`, `requireGuest()`.
- `app/models/UserModel.php` — Prepared-statement CRUD for registration, login lookup, email/password updates, and remember token storage.
- `app/controllers/AuthController.php` — Registration, login (with `session_regenerate_id(true)` and Remember Me), and logout.
- `app/controllers/UserController.php` — Profile display, email update, and change password (`password_verify` current password first).
- `app/views/auth/{login,register}.php` and `app/views/user/{profile,change-password}.php`.
- Updated `app/core/Router.php` and `app/views/layout.php`.

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Import `week-13/homework/product_app/sql/schema.sql` into phpMyAdmin.
3. Open `http://localhost/INS3064-23070310/week-13/homework/product_app/public/index.php` (redirects to `/login` when logged out).
4. Register a new account or sign in with `demo` / `password123`.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W13 | Homework 13 | Product App Authentication | 23070310`)*
