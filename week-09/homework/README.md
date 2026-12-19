# Week 09 — Homework 09: Robust Calculator

## Task
Build a single-file PHP Robust Calculator (`calculator.php`) demonstrating comprehensive error handling, custom exception classes, append-only error logging, user-friendly color-coded alerts, a sticky form, and session-based calculation history.

## Files

| File | Purpose |
| --- | --- |
| `calculator.php` | Complete single-file PHP application with inline CSS, custom exceptions, error logging, and session history. |
| `.htaccess` | Denies direct web access to `*.log` files (protects `calculator_errors.log`). |

## How to Run
1. Start Apache in XAMPP and place this repo inside `C:\xampp\htdocs\INS3064-23070310\`.
2. Open `http://localhost/INS3064-23070310/week-09/homework/calculator.php`.
3. Test normal calculations (`+`, `-`, `*`, `/`, `%`, `**`) and note division formats to 4 decimal places.
4. Test error cases:
   - Non-numeric input (e.g., `abc + 5`) → `InvalidInputException`
   - Division or modulo by zero (e.g., `10 / 0`, `10 % 0`) → `DivisionByZeroException`
   - Invalid operator (e.g., edited POST operator `&`) → `InvalidOperatorException`
   - Overflow (e.g., `99999 ** 99999`) → `OverflowException`
5. Inspect `calculator_errors.log` generated in the same directory (ignored by Git via `*.log`).

## What I Built
- Three custom exception classes: `DivisionByZeroException`, `InvalidOperatorException`, and `InvalidInputException`, plus built-in `OverflowException` and generic `Exception` fallback.
- Append-only logging in the exact format: `[YYYY-MM-DD HH:MM:SS] ExceptionType: message | Input: "a op b" | IP: user_ip`.
- Sticky form with **Calculate** and **Clear History** buttons and color-coded status boxes (green = success, red = error, yellow = warning).
- Reverse-chronological session calculation history table stored in `$_SESSION['calc_history']`.

## What I Learned
- Detecting floating-point overflow and invalid results with `is_infinite()` and `is_nan()`.
- Protecting runtime log files from direct HTTP access with `.htaccess`.
- Structuring `try-catch-catch` chains cleanly from most specific exception to generic fallback.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W09 | Homework 09 | Robust Calculator | 23070310`)*
