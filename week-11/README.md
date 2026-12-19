# Week 11 — Programming Techniques (OOP & MVC)

Nguyen Long Vu · 23070310 · INS3064

| Assignment | Source | Demo |
| --- | --- | --- |
| Exercise 11 | [Base `Model`, `ProductModel`, MVC Mini App & `Renderable` Views](exercise/) | *(Add YouTube URL after recording OBS demo)* |
| Homework 11 | [OOP & MVC Contact Manager (`contact_manager/`)](homework/) | *(Add YouTube URL after recording OBS demo)* |

## Three takeaways

1. Encapsulating PDO queries inside a base `Model` class and extending it into domain models (`ProductModel`, `ContactModel`) removes duplicate SQL and centralizes validation.
2. Separating an application into Models (data), Views (HTML presentation), Controllers (request logic), and a front-controller `Router` makes PHP projects clean and maintainable.
3. Using namespaces with `spl_autoload_register()`, the Singleton pattern (`Database::getInstance()`), and view interfaces/abstract classes (`Renderable` / `BaseView`) enforces strict architecture without manual `require` chains.
