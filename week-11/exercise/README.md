# Week 11 — Exercise 11: OOP and MVC in PHP

## Task
Practice Object-Oriented Programming and the MVC pattern in PHP across three progressive exercises:
- **Exercise A (Required):** Reusable `Model` base class (`model.php`), `ProductModel` with validation (`product_model.php`), and CRUD test script (`session11_exercise.php`).
- **Exercise B (Required) & Exercise C (Bonus):** Mini MVC product catalog (`mvc_app/`) with `models/Product.php`, `controllers/ProductController.php`, `index.php` router, `interfaces/Renderable.php`, `views/BaseView.php`, and concrete view classes (`ProductListView`, `ProductDetailView`, `ErrorView`).

## Files

| Path | Purpose |
| --- | --- |
| `model.php` | Base `Model` class with PDO connection and dynamic prepared-statement CRUD (`findAll`, `findById`, `create`, `update`, `delete`). |
| `product_model.php` | `ProductModel extends Model` adding `validate()` and throwing `InvalidArgumentException` on invalid `create()`/`update()`. |
| `session11_exercise.php` | Runs live CRUD + validation tests on `ProductModel` against `store_db` (auto-creates `test_db` fallback if needed). |
| `mvc_app/index.php` | Front controller + router (`?action=list`, `?action=detail&id=X`, 404 via `ErrorView`). |
| `mvc_app/config.php` | PDO connection to `mvc_store` with automatic table creation and sample product seeding. |
| `mvc_app/models/Product.php` | `Product` model (`getAll()`, `getById()`). |
| `mvc_app/controllers/ProductController.php` | Controller coordinating `Product` model and `Renderable` view classes. |
| `mvc_app/interfaces/Renderable.php` | `Renderable` interface enforcing `render(array $data): string`. |
| `mvc_app/views/BaseView.php` | Abstract `BaseView` implementing `Renderable`, `escape()`, and `renderLayout()`. |
| `mvc_app/views/ProductListView.php` | Renders product cards. |
| `mvc_app/views/ProductDetailView.php` | Renders single product detail or not-found message. |
| `mvc_app/views/ErrorView.php` | Renders HTTP error pages (e.g., 404). |

## How to Run
1. Start Apache and MySQL in XAMPP.
2. **Exercise A:** Open `http://localhost/INS3064-23070310/week-11/exercise/session11_exercise.php` to view the automated `ProductModel` CRUD and validation test results.
3. **Exercises B & C:** Open `http://localhost/INS3064-23070310/week-11/exercise/mvc_app/index.php`, click **View Details** on any product (`?action=detail&id=1`), and test `?action=unknown` to see the 404 `ErrorView`.

## Demo Video
*(Add YouTube URL here — Title format: `INS3064 | W11 | Exercise | OOP and MVC | 23070310`)*
