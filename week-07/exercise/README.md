# Week 07 — Exercise 07: Advanced SQL

## Task
Practice advanced SQL querying against the `shop_db` database by writing multi-table `JOIN`s, aggregate reporting queries, subqueries/derived tables, window functions, and relational division:
- **Exercise A (Required):** 6 `JOIN` queries (`INNER JOIN`, `LEFT JOIN`, `IS NULL`, order line items, customer order counts, unordered products).
- **Exercise B (Required):** 5 reporting queries (`GROUP BY`, `HAVING`, `LIMIT`, derived tables, `DATE_FORMAT`).
- **Exercise C (Bonus):** 2 complex queries (Month-over-Month revenue growth with `LAG()`, and customers who bought from every category).

## Files

| File | Purpose |
| --- | --- |
| `session07_exercise.sql` | Complete top-to-bottom SQL script: creates & seeds `shop_db`, then runs all 13 queries across Exercises A, B, and C. |

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin in your browser: `http://localhost/phpmyadmin/`
3. Open the **SQL** tab (or **Import** tab) and execute `week-07/exercise/session07_exercise.sql` from top to bottom.
4. Review the result sets for Exercises A1–A6, B1–B5, and C1–C2.

## What I Built
- Built the complete `shop_db` schema and seed data (6 customers, 5 categories, 10 products, 10 orders, 16 order items).
- Implemented all 6 `JOIN` queries in Exercise A, properly handling unmatched rows (e.g., `Toys` category with no products and `Giang Vo` with 0 orders).
- Implemented all 5 aggregate reports in Exercise B, including a derived table for per-order totals and `HAVING AVG(price) > 50`.
- Implemented both bonus queries in Exercise C using `LAG()` for month-over-month percentage growth and `HAVING COUNT(DISTINCT ...)` for relational division.

## What I Learned
- When to use `INNER JOIN` vs `LEFT JOIN` + `IS NULL` to find missing relationships.
- How derived tables prevent double-counting when averaging aggregated order totals.
- How `LAG()` simplifies month-over-month growth reporting compared to self-joins.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W07 | Exercise | Advanced SQL | 23070310`)*
