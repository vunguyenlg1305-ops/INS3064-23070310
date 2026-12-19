# Week 06 — Exercise 06: Database Design

## Task
Practice relational database design by implementing three database schemas with proper primary keys, foreign keys, constraints, indexes, and 3NF normalization:
- **Exercise A (Required):** Blog database (`blog_users`, `categories`, `posts`, `comments`, `tags`, `post_tags`).
- **Exercise B (Required):** E-commerce database (`customers`, `categories`, `products`, `orders`, `order_items`).
- **Exercise C (Bonus):** Normalize the denormalized `raw_student_courses` table into 3NF (`students`, `instructors`, `courses`, `enrollments`) and reconstruct the original 5 rows with a `JOIN` query.

## Files

| File | Purpose |
| --- | --- |
| `session06_exercise.sql` | Complete top-to-bottom SQL script creating all schemas, constraints, sample records, and the Exercise C verification query. |

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin in your browser: `http://localhost/phpmyadmin/`
3. Open the **SQL** tab (or **Import** tab) and run `week-06/exercise/session06_exercise.sql` from top to bottom.
4. Confirm that three databases are created without errors:
   - `ins3064_w06_blog` (6 tables)
   - `ins3064_w06_ecommerce` (5 tables)
   - `ins3064_w06_university_3nf` (4 tables, plus the 5-row verification `SELECT` output)

## What I Built
- **Exercise A (Blog):** Created 6 `InnoDB` tables modeling 1:N relationships (`blog_users -> posts`, `categories -> posts`, `posts -> comments`, `blog_users -> comments`) and the M:N relationship (`posts <-> tags` via `post_tags` with composite PK `(post_id, tag_id)`), with `ON DELETE CASCADE` / `ON DELETE SET NULL`.
- **Exercise B (E-commerce):** Created 5 `InnoDB` tables including self-referencing `categories.parent_id`, `DECIMAL(10,2)` for prices and totals, historical `order_items.unit_price`, and indexes on `email`, `customer_id`, `status`, and `(order_id, product_id)`.
- **Exercise C (3NF Normalization):** Documented 1NF, 2NF, and 3NF violations in comments, split `raw_student_courses` into `students`, `instructors`, `courses`, and `enrollments`, inserted the 5 original records without redundancy, and verified lossless reconstruction via `JOIN`.

## What I Learned
- How to resolve many-to-many relationships with junction tables and composite primary keys.
- Why monetary values must use `DECIMAL(10,2)` instead of floating-point types and why order line items snapshot `unit_price`.
- How to eliminate partial dependencies (2NF) and transitive dependencies (3NF) cleanly.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W06 | Exercise | Database Design | 23070310`)*
