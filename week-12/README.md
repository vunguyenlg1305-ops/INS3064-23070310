# Week 12 — Web Application Development (CRUD, Uploads & Dashboard)

Nguyen Long Vu · 23070310 · INS3064

| Assignment | Source | Demo |
| --- | --- | --- |
| Exercise 12 | [Product Manager (`product_manager/` — CRUD, Image Upload & Dashboard)](exercise/) | *(Add YouTube URL after recording OBS demo)* |
| Homework 12 | [MVC Product Management System (`product_app/` — Categories, Products, Uploads, Pagination & Filters)](homework/) | *(Add YouTube URL after recording OBS demo)* |

## Three takeaways

1. The POST-Redirect-GET (PRG) pattern paired with session flash messages prevents duplicate form submissions on browser refresh and keeps UX clean.
2. Safe file uploads validate size, extension, and true MIME type with `finfo_file()`, rename files using `bin2hex(random_bytes(16))`, move them with `move_uploaded_file()`, and delete obsolete files on replacement.
3. Combining pagination (`COUNT(*)` + `LIMIT`/`OFFSET`), partial search (`LIKE`), and category filtering inside prepared statements keeps multi-entity MVC apps fast and SQL-injection safe.
