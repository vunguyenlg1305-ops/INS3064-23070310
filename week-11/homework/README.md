# Week 11 — Homework 11: OOP & MVC Contact Manager

## Task
Refactor the Homework 10 Contact Manager into a clean Object-Oriented MVC architecture featuring a Singleton `Database` class, abstract `Model` hierarchy, `ContactModel`, `ContactController`, front-controller `Router`, and `spl_autoload_register()` namespace autoloading.

## Folder Structure (`contact_manager/`)
- `public/index.php` — Front controller, `spl_autoload_register()`, and router dispatch
- `public/css/style.css` — Shared stylesheet
- `config/database.php` — Database connection configuration
- `app/core/Database.php` — Singleton PDO wrapper (`App\Core\Database`)
- `app/core/Router.php` — Route dispatcher (`App\Core\Router`)
- `app/models/Model.php` — Abstract base model (`App\Models\Model`)
- `app/models/ContactModel.php` — Prepared-statement CRUD & search (`App\Models\ContactModel`)
- `app/controllers/ContactController.php` — Actions: `index()`, `create()`, `store()`, `edit()`, `update()`, `delete()`
- `app/views/layout.php` — Shared header, flash messages, and footer
- `app/views/contacts/` — `index.php`, `create.php`, `edit.php`, `delete.php`

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Ensure `contact_manager` database exists (import `week-10/homework/contact_manager/setup.sql` if not already imported).
3. Open `http://localhost/INS3064-23070310/week-11/homework/contact_manager/public/index.php`.
4. Test listing, searching, sorting, creating, editing, and deleting contacts through the single front controller (`?route=/`, `?route=/create`, `?route=/edit&id=1`, `?route=/delete&id=1`).

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W11 | Homework 11 | OOP MVC Contact Manager | 23070310`)*
