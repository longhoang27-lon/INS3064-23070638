# Product Management System (Homework 12)

## Setup
1. Start Apache and MySQL in XAMPP.
2. Import `sql/schema.sql` in phpMyAdmin. It creates the `product_app` database with 5 categories and 24 products.
3. Check `config/database.php` (default: `root`, empty password).
4. Open http://localhost/INS306404/week-12/homework/product_app/public/

## Architecture
- `public/index.php` is the only entry point. It registers the autoloader and the routes, then calls `Router::dispatch()`.
- `app/core/`: `Database` (Singleton PDO), `Router` (route table), `Controller` (render, redirect with flash, 404), `ImageUpload` (safe upload).
- `app/models/`: `CategoryModel` and `ProductModel` hold all SQL (prepared statements only).
- `app/controllers/`: `CategoryController` and `ProductController` read the request, call the models and choose a view.
- `app/views/`: HTML only. Every value is printed through `e()` (`htmlspecialchars`).

## Routes (`index.php?route=...`)
| Route | Method | Action |
|---|---|---|
| `products` (home) | GET | List with `q` (name search), `category` (filter) and `page` |
| `products/show&id=N` | GET | Detail page |
| `products/create` / `products/store` | GET / POST | Add form / validate, upload and insert |
| `products/edit&id=N` / `products/update` | GET / POST | Edit form / validate, optional image replacement |
| `products/delete&id=N` | GET / POST | Confirmation page / delete row and image file |
| `categories`, `categories/create`, `categories/store`, `categories/edit`, `categories/update`, `categories/delete` | GET / POST | Same pattern for categories |
