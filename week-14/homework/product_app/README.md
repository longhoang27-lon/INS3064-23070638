# Secured Product Management System (Homework 14)

## Setup
1. Start Apache and MySQL in XAMPP.
2. Import `sql/schema.sql` in phpMyAdmin. It creates the `product_app` database with a `users` table, 5 categories and 24 products.
   Demo account: **demo / password123** (or register a new one).
3. Check `config/database.php` (default: `root`, empty password).
4. Open http://localhost/INS306404/week-14/homework/product_app/public/

## Security features (Homework 14)
See [SECURITY_CHECKLIST.md](SECURITY_CHECKLIST.md) for the full list.
- **CSRF:** every POST form has a hidden `csrf_token`; the Router rejects a POST without a valid token with **403 Forbidden**.
- **XSS:** every value is printed through `e()` (`htmlspecialchars`, `ENT_QUOTES`, UTF-8).
- **SQL injection:** prepared statements only, emulated prepares off.
- **Headers:** `X-Content-Type-Options`, `X-Frame-Options`, `X-XSS-Protection`, `Referrer-Policy`, `Content-Security-Policy` on every response.
- **Rate limit:** 5 failed logins per IP in 15 minutes (`storage/ratelimit/`), reset on success.
- **Uploads:** extension + size + `finfo` MIME + `getimagesize()`, random names, scripts blocked in `public/uploads/`.
- **Errors:** `display_errors` off; private folders blocked with `.htaccess`.

To try the lockout: enter a wrong password 5 times. To unlock early, delete the `.json` files in `storage/ratelimit/`.

## Architecture
- `public/index.php` is the only entry point. It registers the autoloader, starts the session with `Auth::startSession()`, tries `Auth::attemptRemember()`, registers the routes, then calls `Router::dispatch()`.
- Every route has an access level: `auth` (login required, the default) or `guest` (login and register only). The Router checks it before the controller runs.
- `app/core/`: `Database` (Singleton PDO), `Router` (route table + access check), `Controller` (render, redirect with flash, 404), `ImageUpload` (safe upload), `Auth` (session, login, remember me, logout), `Csrf` (token), `Security` (headers), `RateLimiter` (login limit).
- `app/models/`: `UserModel`, `CategoryModel` and `ProductModel` hold all SQL (prepared statements only).
- `app/controllers/`: `AuthController` (register, login, logout), `UserController` (profile, change password), `CategoryController` and `ProductController` read the request, call the models and choose a view.
- `app/views/`: HTML only. Every value is printed through `e()` (`htmlspecialchars`).

## Routes (`index.php?route=...`)
| Route | Method | Action |
|---|---|---|
| `login` / `login/submit` | GET / POST | Login form / check password (guests only) |
| `register` / `register/submit` | GET / POST | Register form / create account (guests only) |
| `logout` | POST | Log out |
| `profile` / `profile/update` | GET / POST | Profile page / change email |
| `password` / `password/update` | GET / POST | Change password form / save |
| `products` (home) | GET | List with `q` (name search), `category` (filter) and `page` |
| `products/show&id=N` | GET | Detail page |
| `products/create` / `products/store` | GET / POST | Add form / validate, upload and insert |
| `products/edit&id=N` / `products/update` | GET / POST | Edit form / validate, optional image replacement |
| `products/delete&id=N` | GET / POST | Confirmation page / delete row and image file |
| `categories`, `categories/create`, `categories/store`, `categories/edit`, `categories/update`, `categories/delete` | GET / POST | Same pattern for categories |
