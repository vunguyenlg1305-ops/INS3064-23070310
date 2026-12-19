# Exercise 04 — Three relational databases
Hoang Thi Yen Nhi · 23070466

## Task
Create three schemas and demonstrate how foreign keys preserve relationships.

## Files
[session04_exercise.sql](session04_exercise.sql) contains sections A, B and C with sample data and checks.

## How to run
1. Start Apache and MySQL in XAMPP and open [phpMyAdmin](http://localhost/phpmyadmin/).
2. Use a clean server where none of the three database names below exist.
3. At server level, choose Import, select the SQL file and run it once.
4. Inspect Structure for constraints and Browse for records. To review results later, run the relevant USE statement and the final queries in that section.

## What I built
- A. student_management has 2 classes and 5 students. The class totals are 2 and 3.
- B. shop_db has 4 categories and 8 products. Flat brush 8 is inactive with zero stock.
- C. library_db has 5 books, 3 members and 5 loans. Two are returned, two are borrowed and one is overdue.

## What I learned
A single book can appear in different loan records. The loan date distinguishes the transactions.

## Problems and how I solved them
The class reference allows NULL so that deleting a class keeps its students. RESTRICT prevents deleting a book or member with a loan history.

## Demo video

[Watch Exercise 04](https://youtu.be/8ExrYZdKfaQ)
