# Week 08 — Exercise 08: Midterm Review Practice (Optional)

## Task
Optional review exercises preparing for the Week 08 practical midterm exam:
- **Exercise A (PHP Form Review):** Self-processing registration form with server-side validation and sanitized output (`session08_exercise.php`).
- **Exercise B (SQL Review):** Three review queries against `shop_db` from Session 7 (active customers with orders, monthly revenue for delivered/shipped orders, top 5 products by units sold).
- **Exercise C (Database Design Review — Bonus):** 3NF schema for an Online Course Management system (`users`, `courses`, `enrollments`, `lessons`, `reviews`) with sample data and 3 verification queries (`session08_exercise.sql`).

## Files

| File | Purpose |
| --- | --- |
| `session08_exercise.php` | Self-processing HTML/PHP registration form with validation and sticky fields. |
| `session08_exercise.sql` | Exercise B queries (`shop_db`) + Exercise C (`online_courses_db`) schema, seed data, and verification queries. |

## How to Run
1. **PHP Form (`session08_exercise.php`):**
   - Start Apache in XAMPP and place this repo in `C:\xampp\htdocs\INS3064-23070310\`.
   - Open `http://localhost/INS3064-23070310/week-08/exercise/session08_exercise.php`.
   - Test both invalid inputs (empty name, short name, numbers in name, invalid email, age outside 18–100, invalid gender) and valid inputs.
2. **SQL Review (`session08_exercise.sql`):**
   - Start MySQL in XAMPP and open phpMyAdmin (`http://localhost/phpmyadmin/`).
   - Ensure `week-07/exercise/session07_exercise.sql` has been run first so `shop_db` exists for Exercise B.
   - Run `session08_exercise.sql` in the **SQL** tab (or **Import** tab).

## What I Built
- A clean, accessible PHP registration form that validates `name`, `email`, `age`, and `gender`, preserves user input on error, and escapes output with `htmlspecialchars()`.
- Three review SQL queries on `shop_db` covering `INNER JOIN`, `GROUP BY`, `DATE_FORMAT()`, status filtering, and `LIMIT`.
- A normalized `online_courses_db` schema (5 `InnoDB` tables with `UNIQUE(student_id, course_id)` on `reviews`), seeded with realistic data and 3 verification queries.
