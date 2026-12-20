# Week 14 — Homework 14: Security Methods (hardening the Product Management System)

## Task
Audit and harden the Homework 13 product app: CSRF tokens on every form, output escaping, prepared statements, security headers, login rate limiting, stronger upload checks, and a `SECURITY_CHECKLIST.md`.

## Files
| File | Purpose |
|---|---|
| `product_app/app/core/Csrf.php` | Session CSRF token, hidden field, `hash_equals()` check, 403 on failure |
| `product_app/app/core/Security.php` | Security headers on every response, `display_errors` off |
| `product_app/app/core/RateLimiter.php` | 5 failed logins per IP in 15 minutes, stored in `storage/ratelimit/` |
| `product_app/app/core/Router.php` | Calls `Csrf::verifyRequest()` before every POST action |
| `product_app/app/core/Auth.php` | New CSRF token after login |
| `product_app/app/controllers/AuthController.php` | Rate limit on login (lockout message, attempts left, reset on success) |
| `product_app/app/core/ImageUpload.php` | Adds `getimagesize()` to the extension, size and `finfo` checks |
| `product_app/app/views/**` | CSRF field in all 11 POST forms; all output through `e()`; new `forbidden.php` (403) |
| `product_app/public/index.php` | Sends the headers first |
| `product_app/public/uploads/.htaccess`, `app/.htaccess`, `config/.htaccess`, `sql/.htaccess`, `storage/.htaccess` | Block scripts in uploads and block private folders |
| `product_app/SECURITY_CHECKLIST.md` | Every security measure, with the file that implements it |
| Everything else in `product_app/` | Homework 12 + 13 (products, categories, uploads, pagination, login) |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `product_app/sql/schema.sql` in phpMyAdmin (database `product_app`).
3. Open http://localhost/INS306404/week-14/homework/product_app/public/
4. Log in with **demo / password123**.

## What I built
- **CSRF:** `Csrf::token()` creates `bin2hex(random_bytes(32))` once per session (and again after login). Every POST form prints `Csrf::field()`. The Router checks the token for every POST in one place, so a controller cannot forget it. A missing or wrong token gives a **403 Forbidden** page.
- **XSS:** all 18 view files were audited; dynamic output goes through `e()` (`htmlspecialchars` with `ENT_QUOTES` and UTF-8) and numbers are cast with `(int)`.
- **SQL injection:** every query in `CategoryModel`, `ProductModel` and `UserModel` is a prepared statement; `ATTR_EMULATE_PREPARES` is `false`.
- **Headers:** `nosniff`, `X-Frame-Options: DENY`, `X-XSS-Protection`, `Referrer-Policy` and the Content-Security-Policy from the brief, on every response; `X-Powered-By` is removed.
- **Rate limiting:** failed logins are saved per IP in a JSON file. After 5 failures in 15 minutes the login is blocked with "Too many login attempts. Please try again in X minute(s)." (HTTP 429). A successful login deletes the counter.
- **Uploads:** extension allowlist, 2 MB limit, `finfo` MIME type, `getimagesize()`, random file name, and `.htaccess` stops scripts from running in `public/uploads/`.

## What I learned
- CSRF works because the browser sends cookies automatically; a secret token in the form is something another site cannot read.
- Checking CSRF in the Router (one place) is safer than in every controller.
- `$_FILES['type']` comes from the browser and can be faked, so the server must read the file itself.

## Problems and how I solved them
- `session_regenerate_id()` keeps the session data, so the old CSRF token would survive login. `Auth::login()` now creates a new one.
- The rate-limit file name uses `hash('sha256', $ip)`, so an IP address can never become a strange file path.
- The project is inside `htdocs`, so `config/` and `storage/` could be opened in the browser. Each private folder now has `Require all denied`.

## Tested
POST without token or with a wrong token → 403 (login, logout, product delete); token changes after login; product named `<script>alert('xss')</script>` is shown as text; 5 wrong passwords → lockout (429), correct password still blocked while locked, counter reset after success; all 5 headers present; text file renamed `.png` and a PNG header + PHP code are rejected; a real PNG is saved with a random name; CRUD and logout with a valid token still work.

## Demo video
Video: TODO
