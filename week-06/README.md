# Week 06 — Database Design

Nguyen Long Vu · 23070310 · INS3064

| Assignment | Source | Demo |
| --- | --- | --- |
| Exercise 06 | [Blog, E-commerce, and 3NF Normalization](exercise/) | *(Add YouTube URL after recording OBS demo)* |
| Homework 06 | [Online Bookstore Database Design (ERD & 3NF Schema)](homework/) | [Watch Homework 06 Demo](https://www.youtube.com/watch?v=vy0yxd7pCzw) |

## Three takeaways

1. Normalization (1NF, 2NF, 3NF) eliminates repeating groups, partial dependencies, and transitive dependencies so data stays consistent without update anomalies.
2. Many-to-many (M:N) relationships are resolved in relational databases using junction tables with composite primary keys and foreign keys referencing both parent tables.
3. Enforcing `PRIMARY KEY`, `FOREIGN KEY` (`ON DELETE` / `ON UPDATE`), `UNIQUE`, `NOT NULL`, `CHECK`, and `DECIMAL` for monetary values protects data integrity at the database level.
