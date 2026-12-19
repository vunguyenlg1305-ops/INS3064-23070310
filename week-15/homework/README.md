# Week 15 — Homework 15: AJAX-Powered Product Management System

## Task
Extend Week 14's hardened `product_app/` with jQuery + AJAX features and RESTful JSON API endpoints while keeping all security protections (CSRF via `X-CSRF-Token`, prepared statements, `htmlspecialchars()`, rate limiting, secure file uploads, security headers).

## Key Additions
- `app/controllers/ApiController.php` — JSON endpoints:
  - `GET /api/products` (supports `?search=` and `?category_id=`)
  - `POST /api/products` (supports `FormData` image upload)
  - `DELETE /api/products/{id}` (or `POST` with `_method=DELETE`)
  - `GET /api/categories`
- `public/js/app.js` — jQuery AJAX CRUD, modal add form with `FormData`, animated delete, 300ms debounced live search + combined category filter, loading spinner, toast notifications, and error handling.
- `app/views/products/_product_row.php` — Server-side row partial for progressive enhancement reference.
- Updated `Security.php` (allows `https://code.jquery.com` in CSP), `Csrf.php` (validates `X-CSRF-Token` header on POST/DELETE), `Router.php`, `layout.php`, `products/index.php`, and `public/css/style.css`.

## How to Run
1. Import `week-15/homework/product_app/sql/schema.sql` (if not already imported).
2. Open `http://localhost/INS3064-23070310/week-15/homework/product_app/public/index.php`.
3. Log in (`demo` / `password123`).
4. Open DevTools **Network** tab, type in live search (verify 300ms debounce), filter by category, add a product via the modal (with image upload), and delete a product with fade-out animation.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W15 | Homework 15 | AJAX Product Management System | 23070310`)*
