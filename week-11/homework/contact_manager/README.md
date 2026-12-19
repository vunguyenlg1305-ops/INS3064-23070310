# Contact Manager (OOP & MVC Edition)

**Course:** INS3064 — Week 11 Homework 11  
**Student:** Nguyen Long Vu (`23070310`)

## Architecture Overview
- **Front Controller (`public/index.php`)**: Starts the session, registers a PSR-4-style `spl_autoload_register()` loader mapping `App\Core`, `App\Models`, and `App\Controllers` to `app/`, and dispatches requests through `App\Core\Router`.
- **Singleton Database (`app/core/Database.php`)**: Guarantees a single PDO connection per request (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`, native prepared statements).
- **Models (`app/models/Model.php`, `ContactModel.php`)**: Abstract base `Model` injects the PDO connection; `ContactModel` encapsulates all SQL queries with prepared statements.
- **Controller (`app/controllers/ContactController.php`)**: Validates input, manages flash messages, invokes `ContactModel`, and renders views inside `app/views/layout.php`.
- **Views (`app/views/contacts/*.php`)**: Pure HTML presentation templates using `htmlspecialchars()` escaping.

## Setup
1. Import `week-10/homework/contact_manager/setup.sql` into phpMyAdmin to create the `contact_manager` database.
2. Update credentials in `config/database.php` if your MySQL user/password differs from XAMPP defaults (`root` / empty password).
3. Visit `http://localhost/INS3064-23070310/week-11/homework/contact_manager/public/index.php`.
