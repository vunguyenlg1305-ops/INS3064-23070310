-- ============================================================================
-- INS3064 - Session 07: Homework 07 - Advanced Bookstore SQL Queries
-- Student: Nguyen Long Vu
-- Student ID: 23070310
-- Assignment: Homework 07 (Advanced SQL)
-- Date: 2026-12-19
-- Dependency: Run week-06/homework/bookstore_db.sql BEFORE running this file.
-- ============================================================================

USE bookstore_db;

-- ----------------------------------------------------------------------------
-- Query 1 (INNER JOIN): Books with Authors
-- Lists all books along with their authors. Books with multiple authors
-- appear once per author (e.g., "The Pragmatic Programmer (20th Anniv.)").
-- ----------------------------------------------------------------------------
SELECT
    b.title AS book_title,
    b.isbn,
    a.full_name AS author_name
FROM books b
INNER JOIN book_authors ba ON b.book_id = ba.book_id
INNER JOIN authors a ON ba.author_id = a.author_id
ORDER BY b.title, ba.author_order;

/*
Expected Output (11 rows):
| book_title                             | isbn           | author_name      |
|----------------------------------------|----------------|------------------|
| Clean Architecture                     | 978-0134494166 | Robert C. Martin |
| Clean Code                             | 978-0132350884 | Robert C. Martin |
| Database Internals                     | 978-1492040347 | Martin Kleppmann |
| Designing Data-Intensive Applications  | 978-1449373320 | Martin Kleppmann |
| HTML and CSS: Design and Build Websites| 978-1118008188 | Jon Duckett      |
| JavaScript and jQuery                  | 978-1118531648 | Jon Duckett      |
| Kafka on the Shore                     | 978-1400079278 | Haruki Murakami  |
| Norwegian Wood                         | 978-0375704024 | Haruki Murakami  |
| PHP & MySQL: Server-side Web Dev       | 978-1119149224 | Jon Duckett      |
| The Pragmatic Programmer (20th Anniv.) | 978-0135957059 | Andrew Hunt      |
| The Pragmatic Programmer (20th Anniv.) | 978-0135957059 | David Thomas     |
*/


-- ----------------------------------------------------------------------------
-- Query 2 (Multi-table JOIN): Order Details
-- Lists all order line items with customer name, order date, book title,
-- quantity, and computed line total, ordered by order date descending.
-- ----------------------------------------------------------------------------
SELECT
    o.order_id,
    c.full_name AS customer_name,
    o.order_date,
    b.title AS book_title,
    oi.quantity,
    (oi.quantity * oi.unit_price) AS line_total
FROM orders o
INNER JOIN customers c ON o.customer_id = c.customer_id
INNER JOIN order_items oi ON o.order_id = oi.order_id
INNER JOIN books b ON oi.book_id = b.book_id
ORDER BY o.order_date DESC, o.order_id DESC, b.title;

/*
Expected Output (sample of 15 rows):
| order_id | customer_name  | order_date          | book_title                             | quantity | line_total |
|----------|----------------|---------------------|----------------------------------------|----------|------------|
| 6        | Nguyen Long Vu | 2026-12-14 19:50:00 | Kafka on the Shore                     | 1        | 16.95      |
| 6        | Nguyen Long Vu | 2026-12-14 19:50:00 | Norwegian Wood                         | 1        | 15.50      |
| 5        | Do Quang Huy   | 2026-12-10 11:05:00 | Database Internals                     | 1        | 52.00      |
| 5        | Do Quang Huy   | 2026-12-10 11:05:00 | The Pragmatic Programmer (20th Anniv.) | 1        | 45.00      |
| ...      | ...            | ...                 | ...                                    | ...      | ...        |
*/


-- ----------------------------------------------------------------------------
-- Query 3 (4-table JOIN): Books with Publisher and Categories
-- Lists each book's title, publisher name, and every category it belongs to.
-- ----------------------------------------------------------------------------
SELECT
    b.title AS book_title,
    p.name AS publisher_name,
    cat.name AS category_name
FROM books b
INNER JOIN publishers p ON b.publisher_id = p.publisher_id
LEFT JOIN book_categories bc ON b.book_id = bc.book_id
LEFT JOIN categories cat ON bc.category_id = cat.category_id
ORDER BY b.title, cat.name;

/*
Expected Output (sample of 22 rows):
| book_title                             | publisher_name      | category_name        |
|----------------------------------------|---------------------|----------------------|
| Clean Architecture                     | Pearson Education   | Software Engineering |
| Clean Architecture                     | Pearson Education   | Technology           |
| Designing Data-Intensive Applications  | O'Reilly Media      | Databases            |
| Designing Data-Intensive Applications  | O'Reilly Media      | Software Engineering |
| Designing Data-Intensive Applications  | O'Reilly Media      | Technology           |
| ...                                    | ...                 | ...                  |
*/


-- ----------------------------------------------------------------------------
-- Query 4 (GROUP BY Aggregate): Sales by Book
-- Shows total quantity sold and total revenue for each book, ordered by
-- total revenue descending. Uses LEFT JOIN to include unsold books as 0.
-- ----------------------------------------------------------------------------
SELECT
    b.title AS book_title,
    COALESCE(SUM(oi.quantity), 0) AS total_quantity_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM books b
LEFT JOIN order_items oi ON b.book_id = oi.book_id
GROUP BY b.book_id, b.title
ORDER BY total_revenue DESC, b.title;

/*
Expected Output (10 rows):
| book_title                              | total_quantity_sold | total_revenue |
|-----------------------------------------|---------------------|---------------|
| The Pragmatic Programmer (20th Anniv.)  | 2                   | 90.00         |
| PHP & MySQL: Server-side Web Dev        | 2                   | 76.00         |
| HTML and CSS: Design and Build Websites | 2                   | 59.98         |
| Database Internals                      | 1                   | 52.00         |
| Designing Data-Intensive Applications   | 1                   | 49.99         |
| Clean Architecture                      | 1                   | 42.00         |
| Clean Code                              | 1                   | 39.50         |
| JavaScript and jQuery                   | 1                   | 34.99         |
| Kafka on the Shore                      | 2                   | 33.90         |
| Norwegian Wood                          | 2                   | 31.00         |
*/


-- ----------------------------------------------------------------------------
-- Query 5 (LEFT JOIN + GROUP BY): Customer Order Summary
-- Shows the number of orders placed and total amount spent for every customer,
-- including customers with zero orders.
-- ----------------------------------------------------------------------------
SELECT
    c.full_name AS customer_name,
    COUNT(o.order_id) AS total_orders,
    COALESCE(SUM(o.total_amount), 0.00) AS total_spent
FROM customers c
LEFT JOIN orders o ON c.customer_id = o.customer_id
GROUP BY c.customer_id, c.full_name
ORDER BY total_spent DESC, c.full_name;

/*
Expected Output (5 rows):
| customer_name  | total_orders | total_spent |
|----------------|--------------|-------------|
| Nguyen Long Vu | 2            | 150.43      |
| Le Hoang Nam   | 1            | 102.98      |
| Do Quang Huy   | 1            | 97.00       |
| Tran Minh Anh  | 1            | 84.50       |
| Pham Thu Trang | 1            | 74.45       |
*/


-- ----------------------------------------------------------------------------
-- Query 6 (Scalar Subquery): Books Above Average Price
-- Lists all books whose price is strictly greater than the average catalog price.
-- ----------------------------------------------------------------------------
SELECT
    b.title AS book_title,
    b.price
FROM books b
WHERE b.price > (SELECT AVG(price) FROM books)
ORDER BY b.price DESC;

/*
Expected Output (6 rows; avg price = 36.39):
| book_title                             | price |
|----------------------------------------|-------|
| Database Internals                     | 52.00 |
| Designing Data-Intensive Applications  | 49.99 |
| The Pragmatic Programmer (20th Anniv.) | 45.00 |
| Clean Architecture                     | 42.00 |
| Clean Code                             | 39.50 |
| PHP & MySQL: Server-side Web Dev       | 38.00 |
*/


-- ----------------------------------------------------------------------------
-- Query 7 (Nested Subquery, No LIMIT): Best-Selling Author
-- Finds the author(s) whose books have sold the most total copies. Uses a
-- nested subquery with MAX() instead of LIMIT so ties are handled accurately.
-- ----------------------------------------------------------------------------
SELECT
    a.full_name AS author_name,
    SUM(oi.quantity) AS total_quantity_sold
FROM authors a
INNER JOIN book_authors ba ON a.author_id = ba.author_id
INNER JOIN order_items oi ON ba.book_id = oi.book_id
GROUP BY a.author_id, a.full_name
HAVING SUM(oi.quantity) = (
    SELECT MAX(author_sales.total_qty)
    FROM (
        SELECT SUM(oi2.quantity) AS total_qty
        FROM book_authors ba2
        INNER JOIN order_items oi2 ON ba2.book_id = oi2.book_id
        GROUP BY ba2.author_id
    ) AS author_sales
);

/*
Expected Output (1 row):
| author_name | total_quantity_sold |
|-------------|---------------------|
| Jon Duckett | 5                   |
*/


-- ----------------------------------------------------------------------------
-- Query 8 (HAVING): Prolific Reviewers
-- Finds customers who have written more than 2 reviews with a rating of 3 or higher.
-- ----------------------------------------------------------------------------
SELECT
    c.full_name AS customer_name,
    COUNT(r.review_id) AS qualifying_reviews
FROM customers c
INNER JOIN reviews r ON c.customer_id = r.customer_id
WHERE r.rating >= 3
GROUP BY c.customer_id, c.full_name
HAVING COUNT(r.review_id) > 2
ORDER BY qualifying_reviews DESC;

/*
Expected Output (1 row):
| customer_name  | qualifying_reviews |
|----------------|--------------------|
| Nguyen Long Vu | 3                  |
*/


-- ----------------------------------------------------------------------------
-- Query 9 (VIEW Creation): Book Sales Summary View
-- Creates v_book_sales_summary combining sales metrics and review ratings per
-- book without double-counting rows (pre-aggregated derived tables).
-- ----------------------------------------------------------------------------
CREATE OR REPLACE VIEW v_book_sales_summary AS
SELECT
    b.title AS book_title,
    b.isbn,
    p.name AS publisher_name,
    COALESCE(sales.total_quantity_sold, 0) AS total_quantity_sold,
    COALESCE(sales.total_revenue, 0.00) AS total_revenue,
    rev.avg_review_rating,
    COALESCE(rev.review_count, 0) AS review_count
FROM books b
INNER JOIN publishers p ON b.publisher_id = p.publisher_id
LEFT JOIN (
    SELECT
        book_id,
        SUM(quantity) AS total_quantity_sold,
        SUM(quantity * unit_price) AS total_revenue
    FROM order_items
    GROUP BY book_id
) sales ON b.book_id = sales.book_id
LEFT JOIN (
    SELECT
        book_id,
        ROUND(AVG(rating), 2) AS avg_review_rating,
        COUNT(*) AS review_count
    FROM reviews
    GROUP BY book_id
) rev ON b.book_id = rev.book_id;

SELECT
    book_title,
    isbn,
    publisher_name,
    total_quantity_sold,
    total_revenue,
    avg_review_rating,
    review_count
FROM v_book_sales_summary
ORDER BY total_revenue DESC, book_title;

/*
Expected Output (sample of 10 rows):
| book_title                              | isbn           | publisher_name    | total_quantity_sold | total_revenue | avg_review_rating | review_count |
|-----------------------------------------|----------------|-------------------|---------------------|---------------|-------------------|--------------|
| The Pragmatic Programmer (20th Anniv.)  | 978-0135957059 | Pearson Education | 2                   | 90.00         | 5.00              | 1            |
| PHP & MySQL: Server-side Web Dev        | 978-1119149224 | John Wiley & Sons | 2                   | 76.00         | 4.50              | 2            |
| HTML and CSS: Design and Build Websites | 978-1118008188 | John Wiley & Sons | 2                   | 59.98         | 5.00              | 1            |
| ...                                     | ...            | ...               | ...                 | ...           | ...               | ...          |
*/


-- ----------------------------------------------------------------------------
-- Query 10 (Combined Complex Query): Monthly Revenue Report (Current Year)
-- Uses a UNION ALL calendar derived table (months 1..12), LEFT JOIN, GROUP BY,
-- and date functions to show every month of the current year (including zero-
-- revenue months).
-- ----------------------------------------------------------------------------
SELECT
    m.month_num,
    MONTHNAME(MAKEDATE(YEAR(CURDATE()), 1) + INTERVAL (m.month_num - 1) MONTH) AS month_name,
    COUNT(DISTINCT o.order_id) AS number_of_orders,
    COALESCE(SUM(oi.quantity), 0) AS total_items_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM (
    SELECT 1 AS month_num
    UNION ALL SELECT 2
    UNION ALL SELECT 3
    UNION ALL SELECT 4
    UNION ALL SELECT 5
    UNION ALL SELECT 6
    UNION ALL SELECT 7
    UNION ALL SELECT 8
    UNION ALL SELECT 9
    UNION ALL SELECT 10
    UNION ALL SELECT 11
    UNION ALL SELECT 12
) m
LEFT JOIN orders o
    ON MONTH(o.order_date) = m.month_num
   AND YEAR(o.order_date) = YEAR(CURDATE())
LEFT JOIN order_items oi
    ON o.order_id = oi.order_id
GROUP BY m.month_num, month_name
ORDER BY m.month_num;

/*
Expected Output (12 rows; current year = 2026):
| month_num | month_name | number_of_orders | total_items_sold | total_revenue |
|-----------|------------|------------------|------------------|---------------|
| 1         | January    | 0                | 0                | 0.00          |
| ...       | ...        | ...              | ...              | ...           |
| 10        | October    | 0                | 0                | 0.00          |
| 11        | November   | 2                | 5                | 202.48        |
| 12        | December   | 4                | 10               | 306.88        |
*/
