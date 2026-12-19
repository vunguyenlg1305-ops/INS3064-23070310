# Week 12 — Exercise 12: Product Manager (CRUD, Image Upload & Dashboard)

## Task
Build a complete Product Manager (`product_manager/`) covering all three exercises:
- **Exercise A (Required):** Full CRUD with `categories` dropdown, server-side validation, sticky forms, PRG pattern, flash messages, and POST-only delete confirmation.
- **Exercise B (Required):** Safe image uploads (`uploads/`) validated with `finfo_file()` MIME check, 2 MB limit, random hex filenames, `move_uploaded_file()`, thumbnail display, and old-image cleanup on replace/delete.
- **Exercise C (Bonus):** Inventory dashboard (`dashboard.php`) using aggregate SQL queries (`COUNT(*)`, `SUM(price * stock)`, `AVG(price)`, `GROUP BY` categories, low stock `< 10`, and most expensive product).

## Files (`product_manager/`)
- `config.php` — PDO connection to `product_manager_db`, table creation, and seeding (4 categories, 5 products) + upload & flash helpers
- `index.php` — Product list with `JOIN`, thumbnails, total count, flash messages, and nav to dashboard
- `create.php` — Add product form with category dropdown and optional image upload
- `edit.php` — Edit product form with current image preview and optional image replacement
- `delete.php` — GET confirmation page and POST-only deletion (also removes uploaded image)
- `dashboard.php` — Summary stat cards, category breakdown, low-stock alert, and most expensive product highlight
- `style.css` — Clean responsive styles
- `uploads/.gitkeep` — Upload directory

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/INS3064-23070310/week-12/exercise/product_manager/index.php` (`config.php` auto-creates and seeds `product_manager_db`).
3. Test adding/editing a product with an image, viewing `dashboard.php`, and deleting a product.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W12 | Exercise | Product Manager CRUD and Upload | 23070310`)*
