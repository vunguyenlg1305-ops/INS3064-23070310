# Week 05 — Exercise 05: Introduction to SQL

## Task
Practice MySQL data manipulation and retrieval through basic CRUD operations, advanced SQL queries, and inventory reporting. Work with `INSERT`, `SELECT`, `UPDATE`, `DELETE`, filtering, sorting, pagination, aggregation, and calculated fields.

## Files

| File | Purpose |
|---|---|
| `exercise_05.sql` | SQL script containing table creation, sample product data, CRUD operations, advanced queries, and inventory reports. |

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Place the project in `C:\xampp\htdocs\ins3064\INS3064-22071204\week-05\exercise\`.
3. Open phpMyAdmin in your browser:

   `http://localhost/phpmyadmin/`
4. Select the **SQL** tab and execute the contents of `exercise_05.sql`.
5. Review the query results to verify the CRUD operations, advanced queries, and inventory reports.

## What I Built

- **Exercise 1 — Basic CRUD**
  - Created a `products` table with ID, name, price, stock, and category fields.
  - Inserted 10 sample products.
  - Retrieved products with prices greater than 100.
  - Updated product prices.
  - Deleted products that were out of stock.

- **Exercise 2 — Advanced Queries**
  - Retrieved the 5 most expensive products using `ORDER BY` and `LIMIT`.
  - Implemented product name searches using `WHERE` and `LIKE`.
  - Counted products grouped by category using `GROUP BY`.
  - Implemented pagination with 10 products per page using `LIMIT` and `OFFSET`.

- **Exercise 3 — Inventory Reporting**
  - Generated a report showing the total number of products.
  - Calculated total inventory value using `price * stock`.
  - Identified products with low stock (`stock < 10`).
  - Ranked products by price.

## What I Learned
- Understanding and performing CRUD operations in MySQL.
- Creating tables and inserting sample records.
- Retrieving and filtering data using `SELECT` and `WHERE`.
- Sorting query results using `ORDER BY`.
- Limiting results using `LIMIT` and `OFFSET`.
- Searching text data using `LIKE`.
- Aggregating data using `COUNT()` and `SUM()`.
- Grouping records using `GROUP BY`.
- Calculating inventory values using expressions.
- Ranking records using SQL ranking functions.

## Problems and How I Solved Them
- Used appropriate SQL conditions to filter products based on price and stock.
- Applied `ORDER BY` with `LIMIT` to retrieve the most expensive products.
- Used `GROUP BY` and aggregate functions to generate category statistics.
- Calculated pagination offsets based on the current page and page size.
- Used calculated expressions and ranking functions to generate inventory reports.

## Demo Video
[Exercise 05 Demo](<YouTube-or-Google-Drive-URL>)
