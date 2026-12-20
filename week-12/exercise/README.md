# Week 12 — Exercise 12: Web Application Development

## Task
Build a Product Manager with full CRUD and a category dropdown (A), add safe image upload (B), and add a dashboard with aggregate statistics (C, bonus).

## Files
| File | Purpose |
|---|---|
| `setup.sql` | Creates the `product_manager` database, 4 categories and 5 products |
| `product_manager/config.php` | PDO connection, creates/seeds tables, adds the `image` column if missing, flash helpers, `handleImageUpload()`, `validateProduct()` |
| `product_manager/index.php` | Exercise A/B — list with JOIN, total count, thumbnails, Edit / Delete |
| `product_manager/create.php` | Exercise A/B — add form (category dropdown from DB), validation, sticky values, upload, Post/Redirect/Get |
| `product_manager/edit.php` | Exercise A/B — pre-filled form, current image preview, optional replacement |
| `product_manager/delete.php` | Exercise A — GET confirmation page, POST delete (also deletes the image file) |
| `product_manager/dashboard.php` | Exercise C (bonus) — 4 stat cards, products per category, low stock alert, most expensive product |
| `product_manager/_nav.php`, `_form.php` | Shared navigation/flash and form fields |
| `product_manager/style.css` | Table, form, button, flash and dashboard styles |
| `product_manager/uploads/` | Uploaded images (`.htaccess` blocks scripts; images are not committed) |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `setup.sql` in phpMyAdmin.
3. Open http://localhost/INS306404/week-12/exercise/product_manager/
4. Dashboard: http://localhost/INS306404/week-12/exercise/product_manager/dashboard.php

## What I built
- **A:** list, add, edit and delete products. Validation: name required, price > 0, stock ≥ 0, category must exist. Errors appear above the form and the values stay. Success messages are flash messages shown once after a redirect.
- **B:** images are checked with `finfo_file()` (JPEG, PNG, GIF, WEBP only) and a 2 MB limit, then saved as `bin2hex(random_bytes(16))` plus the extension that matches the real type. The list shows thumbnails (or a placeholder). Editing keeps the old image unless a new one is chosen; a replaced or deleted product's file is removed.
- **C:** `COUNT`, `SUM(price * stock)`, `AVG`, `GROUP BY` per category, low stock (< 10) and `MAX(price)`.
- Every query with input uses a prepared statement and every output uses `htmlspecialchars()`.

## What I learned
- `finfo_file()` reads the type from the file content, so renaming `virus.php` to `photo.png` does not get past it.
- Choosing the saved extension from the real MIME type (not from the user's file name) means a file can never be saved as `.php`.

## Problems and how I solved them
- An older `products` table has no `image` column, so `config.php` checks with `SHOW COLUMNS` and runs `ALTER TABLE` only when needed.
- A file bigger than PHP's `upload_max_filesize` arrives with an error code instead of a size, so `UPLOAD_ERR_INI_SIZE` is shown as "must be 2 MB or smaller".

## Demo video
Video: TODO
