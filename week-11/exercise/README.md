# Week 11 — Exercise 11: OOP and MVC

## Task
Build a reusable `Model` class with generic CRUD and a `ProductModel` with validation (A), reorganise a product listing into an MVC mini project with a router (B), and refactor the views into classes with an interface and an abstract class (C, bonus).

## Files
| File | Purpose |
|---|---|
| `setup.sql` | Creates the `mvc_store` database with 4 sample products (used by A, B and C) |
| `model.php` | Exercise A — `Model`: `findAll`, `findById`, `create`, `update`, `delete`; INSERT/UPDATE built from array keys with prepared statements |
| `product_model.php` | Exercise A — `ProductModel extends Model`: `validate()` (name, price > 0, stock ≥ 0), `create()` / `update()` throw `InvalidArgumentException` on errors |
| `session11_exercise.php` | Exercise A — test page that runs every Model method and a failing validation |
| `mvc_app/` | Exercise B — `index.php` (router on `?action=`), `config.php`, `models/Product.php`, `controllers/ProductController.php`, `views/layout.php`, `views/product_list.php`, `views/product_detail.php` |
| `mvc_app_bonus/` | Exercise C (bonus) — `interfaces/Renderable.php`, abstract `views/BaseView.php`, `ProductListView`, `ProductDetailView`, `ErrorView`; the controller echoes `$view->render([...])` |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `setup.sql` in phpMyAdmin.
3. Exercise A: http://localhost/INS306404/week-11/exercise/session11_exercise.php
4. Exercise B: http://localhost/INS306404/week-11/exercise/mvc_app/
5. Exercise C: http://localhost/INS306404/week-11/exercise/mvc_app_bonus/
6. Try `?action=detail&id=2`, `?action=detail&id=99` (not found) and `?action=unknown` (404).

## What I built
- **A:** the test page creates "Wireless Mouse", reads it, changes the price to 22.50, deletes it and shows that `findById()` then returns `false`; an empty name and a negative price produce two validation errors.
- **B:** product cards with "View Details"; the detail page shows a "Product not found" message for a wrong id; unknown actions show "404 — Page not found". The controller and model contain no HTML.
- **C:** each view class returns an HTML string; all data goes through `BaseView::escape()`; unknown actions use `ErrorView` with code 404.

## What I learned
- A base class can hold code that every model shares; the child only sets `$table` and adds its own rules.
- Overriding a method and calling `parent::create()` lets the child add validation without copying the SQL.
- An interface is a contract (which methods must exist); an abstract class can also share real code.

## Problems and how I solved them
- Array keys become column names in the dynamic SQL, and column names cannot be bound as parameters. `ProductModel` keeps only the allowed columns (`name`, `price`, `stock`) before building the query.
- `$` before a variable inside a heredoc starts a variable, so the price sign is written as `\$` in the view classes.

## Demo video
Video: TODO
