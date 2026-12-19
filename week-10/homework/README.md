# Week 10 — Homework 10: Contact Manager

## Task
Build a full-featured **Contact Manager** web application using PHP, MySQL, and PDO with prepared statements, server-side validation, search, sortable columns, flash messages, sticky forms, and confirmation-based deletes.

## Files (`contact_manager/`)

| File | Purpose |
| --- | --- |
| `contact_manager/setup.sql` | Creates `contact_manager` database, `contacts` table, and 6 sample contacts. |
| `contact_manager/config.php` | PDO database connection constants, shared `$pdo`, XSS escaping, and flash message helpers. |
| `contact_manager/index.php` | Sortable contact list with total count, name/email search bar, zebra striping, and flash alerts. |
| `contact_manager/add.php` | Add new contact form with validation, unique email check, and sticky input. |
| `contact_manager/edit.php` | Edit existing contact form with validation (preserves own email, rejects duplicates). |
| `contact_manager/delete.php` | GET confirmation screen showing contact details + POST-only deletion. |
| `contact_manager/style.css` | Clean, responsive stylesheet shared across all pages. |

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin (`http://localhost/phpmyadmin/`), go to **Import** or **SQL**, and run `week-10/homework/contact_manager/setup.sql`.
3. Open `http://localhost/INS3064-23070310/week-10/homework/contact_manager/`.
4. Test adding, searching, sorting, editing, and deleting a contact.

## What I Built
- Complete multi-file CRUD application using PDO (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`) with **100% prepared statements**.
- Flash messages in `$_SESSION` cleared after display (`unset()`).
- Sticky forms preserving user input on validation errors and safe `htmlspecialchars()` escaping everywhere.
- Sortable table columns via an allowlisted column map (`name`, `email`, `phone`, `group_name`, `created_at`).

## What I Learned
- Keeping database configuration, business logic, and presentation separated cleanly across files.
- Allowlisting `ORDER BY` column names and sort directions because SQL identifiers cannot be bound as prepared statement parameters.
- Ensuring email uniqueness checks exclude the current row ID during updates (`WHERE email = :email AND id != :id`).

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W10 | Homework 10 | Contact Manager | 23070310`)*
