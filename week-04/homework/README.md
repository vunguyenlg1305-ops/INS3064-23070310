# Homework 04 — University course registration
Nguyen Long Vu · 23070310

## Task
Model course registrations, including retakes, pending grades and a four-point grading scale.

## Files
[university_db.sql](university_db.sql) contains the schema, fictional records and verification queries.

## How to run
**Each run drops and rebuilds university_db. Use only a clean, isolated course instance.**
1. Start Apache and MySQL in XAMPP. Open [phpMyAdmin](http://localhost/phpmyadmin/).
2. At server level, select Import and run university_db.sql.
3. Open university_db. Check the six tables, inspect students and enrollments under Structure and review the sample data in Browse.

## What I built
Five departments, six instructors, eight students, eight courses, five semesters and sixteen enrollments. The final join returns sixteen rows. GPA is a prior transcript value, independent of the sample course grades.

## What I learned
DECIMAL(3,2) stores marks with two decimal places. CHECK limits values to 0–4. A NULL mark is pending, while 0.00 is a recorded result.

## Problems and how I solved them
A unique student-course pair would block retakes. Including semester_id in the unique key lets Bui Nhat An take DS110 in Spring 2025 and Autumn 2025. The same combination cannot be inserted twice in one term.

## Demo video

[Watch Homework 04 Demo](https://www.youtube.com/watch?v=doGwOUAqz7w)
