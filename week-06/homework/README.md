# Week 06 — Homework 06: Online Bookstore Database Design

## Task
Design a complete Third Normal Form (3NF) relational database for an Online Bookstore system, including a text-based Entity-Relationship Diagram (ERD), full SQL schema with constraints and indexes, and realistic sample data covering all 10 required tables.

## Files

| File | Purpose |
| --- | --- |
| `bookstore_erd.md` | Text-based Crow's Foot ERD, full entity/attribute tables, relationships summary, and 3NF justification. |
| `bookstore_db.sql` | Complete SQL script containing the 3NF normalization explanation, `CREATE TABLE` statements for all 10 tables, realistic sample data, and verification queries. |

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin in your browser: `http://localhost/phpmyadmin/`
3. Open the **SQL** tab (or **Import** tab) and execute `week-06/homework/bookstore_db.sql` from top to bottom.
4. Inspect the created `bookstore_db` database (10 `InnoDB` tables with `utf8mb4` encoding) and verify the row counts returned at the bottom of the script.

## What I Built
- **10 Normalized Tables (3NF):** `authors`, `publishers`, `categories` (with self-referencing `parent_id`), `books`, `book_authors`, `book_categories`, `customers`, `orders`, `order_items`, and `reviews`.
- **Relationships & Integrity Constraints:**
  - Resolved M:N relationships (`books <-> authors`, `books <-> categories`) using composite-key junction tables.
  - Enforced `PRIMARY KEY`, `FOREIGN KEY` (`ON DELETE` / `ON UPDATE`), `NOT NULL`, `UNIQUE` (ISBN, emails, category/publisher names, one review per customer per book), `CHECK` (`rating BETWEEN 1 AND 5`, `price > 0`, `stock_quantity >= 0`, `quantity > 0`), and `DEFAULT` values.
- **Realistic Sample Data:** 6 authors, 4 publishers, 6 categories, 10 books, 5 customers, 6 orders, 15 order items, and 10 reviews with synchronized order totals.

## What I Learned
- Translating domain requirements into a clean Crow's Foot ERD before writing SQL DDL.
- Separating entity data cleanly to achieve 3NF while preserving transactional snapshots (`unit_price`, `shipping_address`) in orders.
- Choosing appropriate referential actions (`CASCADE`, `RESTRICT`, `SET NULL`) for each foreign key.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W06 | Homework 06 | Bookstore Database Design | 23070310`)*
