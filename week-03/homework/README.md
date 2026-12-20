# Week 03 — Homework 03

Nguyen Long Vu · 23070310

## Task
Guide a visitor from registration through a programming survey to a summary.

## Files
- [register.php](register.php) — Validate the registration and start the workflow.
- [survey.php](survey.php) — Collect programming preferences.
- [summary.php](summary.php) — Display both sets of answers and allow a restart.

## How to run
Save the files in `C:/xampp/htdocs/INS3064-23070310/week-03/homework/`. Start Apache in XAMPP. No database is needed. Use fictional test data.

[Register](http://localhost/INS3064-23070310/week-03/homework/register.php) · [Survey](http://localhost/INS3064-23070310/week-03/homework/survey.php) · [Summary](http://localhost/INS3064-23070310/week-03/homework/summary.php)

## What I built
Guide a visitor from registration through a programming survey to a summary. The pages use POST and server-side validation.

## Demo checks
1. Open register.php and submit an invalid email. Check the inline error and enter both passwords again.
2. Submit valid fictional details and try the survey without selecting an interest.
3. Choose one or more interests, review the summary, then select Start Over.
4. Open summary.php again. It should redirect to registration.

## What I learned
Session data remains available after a redirect. The passwords are checked and discarded.

## Problems and how I solved them
A new registration clears any earlier survey so that the summary cannot mix two responses.

## Demo video
[Watch Homework 03 Demo](https://www.youtube.com/watch?v=Y4MWLsQkeuw)
