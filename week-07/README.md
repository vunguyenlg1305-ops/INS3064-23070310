# Week 07 — Advanced SQL

Nguyen Long Vu · 23070310 · INS3064

| Assignment | Source | Demo |
| --- | --- | --- |
| Exercise 07 | [JOINs, Aggregates, Reporting & Complex Queries (`shop_db`)](exercise/) | *(Add YouTube URL after recording OBS demo)* |
| Homework 07 | [10 Advanced Bookstore SQL Queries (`bookstore_db`)](homework/) | [Watch Homework 07 Demo](https://www.youtube.com/watch?v=5F14Ei-Vmdg) |

## Three takeaways

1. `INNER JOIN` keeps only matched rows, while `LEFT JOIN` preserves unmatched parent rows (essential for finding empty categories or customers with zero orders).
2. Combining `GROUP BY`, `HAVING`, derived tables, and subqueries turns raw relational tables into accurate business reports (monthly revenue, top customers, average order value).
3. SQL `VIEW`s encapsulate complex multi-table aggregations cleanly for reuse, and window functions like `LAG()` make period-over-period growth calculations concise.
