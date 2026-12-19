# Week 10 — PHP with MySQL

Nguyen Long Vu · 23070310 · INS3064

| Assignment | Source | Demo |
| --- | --- | --- |
| Exercise 10 | [PDO Product CRUD with Search & Pagination (`store_db`)](exercise/) | *(Add YouTube URL after recording OBS demo)* |
| Homework 10 | [Contact Manager CRUD App (`contact_manager/`)](homework/) | *(Add YouTube URL after recording OBS demo)* |

## Three takeaways

1. Always connect to MySQL with PDO using `ERRMODE_EXCEPTION` and `FETCH_ASSOC`, wrapping connections in `try-catch` so raw credentials and stack traces never leak to users.
2. Every query involving user input — including search `LIKE` patterns and `LIMIT`/`OFFSET` integers — must use prepared statements (`bindValue` with `PDO::PARAM_INT` for pagination).
3. Flash messages stored in `$_SESSION` paired with POST-Redirect-GET (PRG) prevent duplicate form submissions and give users clear feedback after create, update, and delete actions.
