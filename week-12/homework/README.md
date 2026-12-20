# Week 12 — Homework 12: Product Management System

## Task
A small MVC web app with categories and products: full CRUD for both, a category dropdown with a foreign key, image upload, pagination, search and filter, flash messages with Post/Redirect/Get, and a responsive layout.

## Files
| File | Purpose |
|---|---|
| `product_app/sql/schema.sql` | `categories` and `products` tables (FK `ON DELETE SET NULL`), 5 categories, 24 products |
| `product_app/config/database.php` | Database settings |
| `product_app/public/index.php` | Front controller: autoloader, route table, dispatch |
| `product_app/public/css/style.css` | Responsive styles (table becomes cards on phones) |
| `product_app/public/uploads/` | Uploaded images (only `.gitkeep` is committed) |
| `product_app/app/core/Database.php` | Singleton PDO connection |
| `product_app/app/core/Router.php` | Maps `?route=` to a controller method, 404 otherwise |
| `product_app/app/core/Controller.php` | Base controller: `render()`, `redirect()` with flash, `notFound()` |
| `product_app/app/core/ImageUpload.php` | Image checks (extension + real MIME type + 2 MB), random file names, delete old files |
| `product_app/app/models/CategoryModel.php` | Category queries, product counts, validation |
| `product_app/app/models/ProductModel.php` | Search + filter + pagination, CRUD, validation |
| `product_app/app/controllers/CategoryController.php` | Category CRUD with delete confirmation |
| `product_app/app/controllers/ProductController.php` | Product CRUD, detail page, upload and image replacement |
| `product_app/app/views/...` | `layout.php`, `not_found.php`, `categories/*`, `products/*` (index, create, edit, show, delete, `_form`) |
| `product_app/README.md` | Setup steps and architecture |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `product_app/sql/schema.sql` in phpMyAdmin.
3. Open http://localhost/INS306404/week-12/homework/product_app/public/

## What I built
- **Categories:** list with the number of products, add, edit, delete. Names must be unique.
- **Products:** list, detail page, add, edit, delete. The category is a dropdown, and the server checks that the chosen id really exists.
- **Foreign key:** `ON DELETE SET NULL`. Deleting a category keeps its products, which then show as "Uncategorized". The confirmation page says how many products are affected.
- **Image upload:** JPG, PNG or GIF up to 2 MB. Both the extension and the real MIME type (`finfo`) must match. The file is saved in `public/uploads/` under a random name. On edit, a new image replaces the old one and the old file is deleted; leaving the field empty keeps the image. Deleting a product deletes its image file.
- **Pagination:** 10 products per page with Previous, page numbers and Next. The current page is highlighted. Page links keep the search and the filter, and a page number that is too large is moved back to the last page.
- **Search and filter:** partial name match with `LIKE`, plus a category dropdown. They can be combined, and both values stay in the form.
- **Feedback:** success messages after create, update and delete (Post/Redirect/Get); validation errors under each field; 404 pages for wrong ids and routes.
- **Security:** prepared statements everywhere (LIMIT/OFFSET bound as integers); all output escaped with `htmlspecialchars`; delete only by POST.

## What I learned
- `LEFT JOIN` keeps products whose `category_id` is NULL, so "Uncategorized" products still appear.
- The browser's file type can be faked, so the server must read the real type from the file content.
- Pagination needs two queries: `COUNT(*)` for the number of pages, then `LIMIT` / `OFFSET` for one page.

## Problems and how I solved them
- With real prepared statements, `LIMIT :limit` fails if the value is bound as a string, so it is bound with `PDO::PARAM_INT`.
- A form larger than PHP's `post_max_size` arrives with an empty `$_POST`. The controller detects this and shows a "file too large" error instead of three confusing errors.
- A browser cannot keep a chosen file after a validation error, so the message asks the user to choose the image again.

## Demo video
[Homework 12 demo](https://youtu.be/cAN3bF3LlPI)
