# Week 07 — Homework 07: Advanced Bookstore SQL Queries

## Task
Write 10 advanced, documented SQL queries against the Online Bookstore database (`bookstore_db`) built in Homework 06, covering multi-table `JOIN`s, `GROUP BY` aggregations, subqueries, `HAVING`, a `VIEW`, and a full-year monthly revenue report.

## Files

| File | Purpose |
| --- | --- |
| `bookstore_queries.sql` | Single SQL file containing all 10 numbered queries, plain-English descriptions, and expected output tables. |

## How to Run
1. Start Apache and MySQL in XAMPP.
2. First run `week-06/homework/bookstore_db.sql` in phpMyAdmin to create and populate `bookstore_db`.
3. Select the `bookstore_db` database, open the **SQL** tab (or **Import** tab), and run `week-07/homework/bookstore_queries.sql`.
4. Verify each query (1–10) executes cleanly and inspect the `v_book_sales_summary` view output.

## What I Built
- **Queries 1–3 (`JOIN`s):** Books with authors (handles co-authored books), order details sorted by date descending, and 4-table `JOIN` across books, publishers, and categories.
- **Queries 4–5 (`GROUP BY`):** Total sales and revenue per book, and customer order summary including zero-order customers via `LEFT JOIN`.
- **Queries 6–7 (Subqueries):** Books priced above the catalog average, and best-selling author(s) using a nested `MAX()` subquery (no `LIMIT`) to handle ties.
- **Query 8 (`HAVING`):** Prolific reviewers with more than 2 reviews rated 3 or higher.
- **Query 9 (`VIEW`):** `v_book_sales_summary` using pre-aggregated derived tables to avoid Cartesian multiplication between order items and reviews.
- **Query 10 (Combined):** 12-month current-year revenue report built with a `UNION ALL` month table, `LEFT JOIN`, `GROUP BY`, and date functions.

## What I Learned
- Why pre-aggregating `order_items` and `reviews` inside separate derived tables prevents inflated sums when building summary `VIEW`s.
- How to handle ties properly in "top-N" queries using nested subqueries instead of `LIMIT`.
- How to generate a complete 12-month reporting axis using `UNION ALL` and `LEFT JOIN`.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W07 | Homework 07 | Bookstore Queries | 23070310`)*
