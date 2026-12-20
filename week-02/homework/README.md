# Week 02 — Homework 02: Student Grade Calculator

Nguyen Long Vu · 23070310

## Task
Calculate and rank results for seven fictional students with four scores each.

## Files
[grade_calculator.php](grade_calculator.php) contains the sample data, functions, sorting and styled HTML table.

## How to run
1. Save the file in `C:\xampp\htdocs\INS3064-23070310\week-02\homework\`.
2. Start Apache in XAMPP.
3. Open [the calculator](http://localhost/INS3064-23070310/week-02/homework/grade_calculator.php).

## What I built
The table shows each student's rank, name, scores, average, highest score, lowest score and color-coded grade.

## What I learned
A for loop sums the scores. A foreach loop processes each student. Sorting the finished results before printing them keeps each rank aligned with its row.

## Problems and how I solved them
Using inclusive lower bounds in descending order gives 90 an A, 80 a B, 70 a C and 60 a D. The sample data also tests all zeros, all hundreds and a single zero among passing scores.

## Demo video
[Watch Homework 02 Demo](https://www.youtube.com/watch?v=KdNSbOWoOBk)
