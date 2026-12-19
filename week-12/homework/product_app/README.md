# Product Management System (`product_app`)

**Course:** INS3064 — Week 12 Homework 12  
**Student:** Nguyen Long Vu (`23070310`)

## Features
- **OOP & MVC Architecture:** `spl_autoload_register()`, Singleton `Database`, `Router`, abstract `Model`, `CategoryModel`, `ProductModel`, `CategoryController`, `ProductController`, and shared `layout.php`.
- **Categories CRUD:** Create, read, update, and delete categories (`ON DELETE SET NULL` keeps products intact when a category is deleted).
- **Products CRUD:** Create, read, detail view, update, and delete products with category dropdown populated from the database.
- **Safe Image Upload:** Validates file size (≤ 2 MB), file extension, AND real MIME type via `finfo_file()` (JPEG, PNG, GIF), stores files in `public/uploads/` with random hex filenames, and removes replaced/deleted images.
- **Pagination + Search + Filter:** 10 products per page, partial name search (`LIKE`), category dropdown filter, combined together and preserved across page links.
- **Security & UX:** 100% prepared statements, `htmlspecialchars()` output escaping, sticky forms, POST-Redirect-GET with session flash messages, and responsive CSS.

## Setup
1. Import `sql/schema.sql` in phpMyAdmin to create `product_app_db` with sample data (5 categories, 15 products).
2. Adjust credentials in `config/database.php` if your MySQL setup differs from XAMPP defaults (`root` / empty password).
3. Open `http://localhost/INS3064-23070310/week-12/homework/product_app/public/index.php`.
