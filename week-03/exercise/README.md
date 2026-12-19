# Week 03 — Exercise 03

Hoang Thi Yen Nhi · 23070466

## Task
Validate contact details, calculate an equation and track login attempts.

## Files
- [contact.php](contact.php) — Validate four fields and show a summary.
- [calculator.php](calculator.php) — Apply one of four arithmetic operations.
- [login.php](login.php) — Lock a practice account after three failures.

## How to run
Save the files in `C:/xampp/htdocs/INS3064-23070466/week-03/exercise/`. Start Apache in XAMPP. No database is needed. Use fictional test data.

[Contact](http://localhost/INS3064-23070466/week-03/exercise/contact.php) · [Calculator](http://localhost/INS3064-23070466/week-03/exercise/calculator.php) · [Login](http://localhost/INS3064-23070466/week-03/exercise/login.php)

## What I built
Validate contact details, calculate an equation and track login attempts. The pages use POST and server-side validation.

## Demo checks
1. Try an invalid email and a short message, then correct them. Check that the other fields are retained.
2. Compare 15 + 7 with 15 / 0. Try a nonnumeric input.
3. Try three incorrect logins. Use Reset Attempts, then use the local classroom credentials `admin` and `123456`. This is a simulation only.

## What I learned
A session counter survives separate requests. The server checks the lock before evaluating the login.

## Problems and how I solved them
Checking for a zero divisor before division avoids a runtime error.

## Demo video
https://youtu.be/iuqnWL5XcWM
