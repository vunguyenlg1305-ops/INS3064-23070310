# Week 09 — Exercise 09: Error Handling and Debugging

## Task
Practice structured PHP error handling across three integrated exercises in a single file (`session09_exercise.php`):
- **Exercise A (Required):** Safe registration form processing with `try-catch-finally`, duplicate username check (`"admin"`), and simulated DB save failure (`error_*`).
- **Exercise B (Required):** Custom exceptions (`ValidationException` with `$errors` array and `DatabaseException` with `$query` string) handled separately inside `UserRegistrationController`.
- **Exercise C (Bonus):** Reusable `ErrorLogger` class writing timestamped `INFO`, `WARNING`, and `ERROR` entries to `logs/app.log` and displaying the last 5 color-coded log lines.

## Files

| File | Purpose |
| --- | --- |
| `session09_exercise.php` | Self-contained PHP page implementing Exercises A, B, and C with inline CSS. |

## How to Run
1. Start Apache in XAMPP and place this repo inside `C:\xampp\htdocs\INS3064-23070310\`.
2. Open `http://localhost/INS3064-23070310/week-09/exercise/session09_exercise.php`.
3. Test Exercise A/C with empty fields, invalid email, short password, mismatched passwords, username `admin`, username `error_test`, and valid input.
4. Test Exercise B with empty fields (`ValidationException`), username `db_error_test` (`DatabaseException`), and valid input.
5. Check the color-coded recent log panel at the bottom (backed by `logs/app.log`, ignored by Git via `*.log`).

## What I Built
- Full `try-catch-finally` registration processor with sticky form fields and guaranteed `"Processing attempt completed"` log entry.
- `ValidationException`, `DatabaseException`, and `UserRegistrationController` with separate `catch` blocks plus a generic fallback `catch (Exception $e)`.
- `ErrorLogger` class that auto-creates `logs/`, appends `[YYYY-MM-DD HH:MM:SS] [LEVEL] message` lines, and returns the most recent N log entries.

## What I Learned
- How custom exception subclasses carry structured diagnostic context (`getErrors()`, `getQuery()`).
- Why `finally` is ideal for audit/status messages that must run regardless of success or failure.
- How to implement simple file-based logging safely with `FILE_APPEND`.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W09 | Exercise | Error Handling | 23070310`)*
