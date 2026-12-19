# Week 10 — Exercise 10: PHP with MySQL (PDO CRUD)

## Task
Build a complete single-file PHP + MySQL PDO application (`session10_exercise.php`) against the `store_db` database covering:
- **Exercise A (Required):** Connect with PDO (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`) and display all products sorted by name with formatted prices.
- **Exercise B (Required):** Full CRUD routed via `?action=list|add|edit|delete` using prepared statements, input validation, and POST-only delete with confirmation.
- **Exercise C (Bonus):** Parameterized search by product name (`LIKE`) and pagination (10 products per page) using `PDO::PARAM_INT` for `LIMIT`/`OFFSET`, preserving search terms across page links.

## Files

| File | Purpose |
| --- | --- |
| `store_db_setup.sql` | Creates and seeds `store_db` (`products` table with 15 sample items). |
| `session10_exercise.php` | Single-file PDO CRUD app with search, pagination, validation, and XSS escaping. |

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin (`http://localhost/phpmyadmin/`), go to the **Import** or **SQL** tab, and run `week-10/exercise/store_db_setup.sql`.
3. Open `http://localhost/INS3064-23070310/week-10/exercise/session10_exercise.php`.
4. Test listing, adding, editing, deleting, searching (e.g., `book`), and pagination (page 1 & page 2).

## What I Built
- Secure PDO connection with friendly error handling and no raw database error exposure.
- Complete CRUD lifecycle using named placeholders (`:name`, `:description`, `:price`, `:stock`, `:category`, `:id`).
- Search + pagination preserving query strings (`?q=...&page=...`) and showing `"Showing X–Y of Z products"`.

## What I Learned
- Why `PDO::PARAM_INT` is required when binding `LIMIT` and `OFFSET` values with native prepared statements (`ATTR_EMULATE_PREPARES => false`).
- How POST-only deletes protect against accidental deletion by browser prefetching or crawlers.
- How to keep search terms synchronized across pagination links safely using `http_build_query()` and `htmlspecialchars()`.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W10 | Exercise | PHP with MySQL PDO CRUD | 23070310`)*
