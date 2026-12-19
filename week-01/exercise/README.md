# Week 01 — Exercise 01: Introduction to PHP

Hoang Thi Yen Nhi · 23070466 · INS3064

## Task
Use PHP to print two messages, display personal information in HTML and select a greeting based on the current hour.

## Files
- [hello.php](hello.php) — A: output and comments.
- [personal.php](personal.php) — B: variables, a list of hobbies and the local time.
- [greeting.php](greeting.php) — C: a greeting and background color for each time period.

## How to run
1. Place the files in `C:\xampp\htdocs\INS3064-23070466\week-01\exercise\`.
2. Start Apache in XAMPP.
3. Open [A](http://localhost/INS3064-23070466/week-01/exercise/hello.php), [B](http://localhost/INS3064-23070466/week-01/exercise/personal.php) and [C](http://localhost/INS3064-23070466/week-01/exercise/greeting.php).
4. Refresh B to see the updated time. Compare C with the current hour in Vietnam.

## What I built
The first page prints two lines. The second displays a profile with one list item per hobby. The third uses yellow for morning, orange for afternoon, purple for evening and dark blue for night.

## What I learned
PHP runs on the server before the browser displays the HTML. A foreach loop lets me add a hobby by editing the array instead of writing another list item.

## Problems and how I solved them
The night period crosses midnight. I checked the three daytime ranges first and used the final else branch for both 22–23 and 0–4.

## Demo video
[Watch Exercise 01 on YouTube](https://youtu.be/p_q0rnVUctA)
