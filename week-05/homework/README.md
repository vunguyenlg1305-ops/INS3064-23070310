# Week 05 — Homework 05: University Database SQL Queries

## Task
Write and execute 10 SQL queries against the University Course Registration database created in Homework 04. Practice retrieving, filtering, sorting, aggregating, and joining relational data using SQL, with comments and expected outputs documenting each query.

## Files

| File | Purpose |
|---|---|
| `university_queries.sql` | SQL script containing 10 documented queries, including descriptions and expected output tables. |

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Make sure the `university_db` database from Homework 04 has been created and populated.
3. Place the project in `C:\xampp\htdocs\ins3064\INS3064-22071204\week-05\homework\`.
4. Open phpMyAdmin in your browser:

   `http://localhost/phpmyadmin/`
5. Select the `university_db` database and open the **SQL** tab.
6. Execute the queries from `university_queries.sql` individually.
7. Compare the actual results with the expected output comments in the SQL file.

## What I Built
- Created 10 SQL queries covering different database operations:
  - **Query 1 — Basic SELECT:** Retrieve all records from a table.
  - **Query 2 — WHERE with Comparison:** Filter students based on GPA.
  - **Query 3 — WHERE with AND/OR:** Combine multiple filtering conditions.
  - **Query 4 — ORDER BY:** Sort records by one or more columns.
  - **Query 5 — LIMIT:** Retrieve a limited number of records.
  - **Query 6 — LIKE:** Search for records matching text patterns.
  - **Query 7 — Aggregate Functions:** Use `COUNT()` and `SUM()` to calculate statistics.
  - **Query 8 — GROUP BY and HAVING:** Group records and filter aggregated results.
  - **Query 9 — Two-Table JOIN:** Retrieve courses alongside instructor information.
  - **Query 10 — Multi-Table JOIN:** Retrieve enrollment details with student names, course titles, semester names, and grades.
- Added descriptive multi-line comments before each query.
- Included expected output tables after each query.
- Used meaningful column aliases with `AS`.
- Followed consistent SQL formatting with uppercase keywords and semicolon-terminated statements.

## What I Learned
- Retrieving data using `SELECT`.
- Filtering records using `WHERE`, comparison operators, `AND`, and `OR`.
- Sorting query results using `ORDER BY`.
- Limiting results using `LIMIT`.
- Searching text patterns using `LIKE` and wildcard characters.
- Performing calculations using aggregate functions such as `COUNT()` and `SUM()`.
- Grouping records using `GROUP BY` and filtering groups using `HAVING`.
- Combining related data using `INNER JOIN`.
- Understanding foreign key relationships when querying multiple tables.
- Improving query readability using column aliases and SQL comments.

## Problems and How I Solved Them
- Ensured the Homework 04 database was created and populated before executing the queries.
- Used table aliases to make multi-table JOIN statements easier to read.
- Selected appropriate columns and join conditions based on the database relationships.
- Used `GROUP BY` and `HAVING` correctly to filter aggregated results.
- Compared actual query results with the documented expected outputs to verify correctness.
- Added descriptive comments and formatted output examples to make each query easier to understand and review.

## Demo Video
[Homework 05 Demo](<[YouTube URL](https://youtu.be/gNhZ7Xh-Ezc?si=HA26iQDEwMQdb27M)>)
