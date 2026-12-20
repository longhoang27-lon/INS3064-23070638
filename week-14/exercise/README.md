# Week 14 — Exercise 14: Security Methods

## Task
Build a secure login (Exercise A) and a secure image upload (Exercise B), and audit a vulnerable PHP file (Exercise C, bonus): CSRF tokens, prepared statements, output escaping, safe uploads stored outside public access.

## Files
| File | Purpose |
|---|---|
| `setup.sql` | Creates the empty `secure_app` database |
| `secure_app/config.php` | Secure session, security headers, PDO, creates `users` + `uploaded_files`, seeds `testuser / password123`, helpers `e()`, `csrfToken()`, `csrfField()`, `verifyCSRF()`, `requireLogin()`, flash |
| `secure_app/login.php` | (A) CSRF first, prepared statement, `password_verify()`, `session_regenerate_id(true)`, generic error |
| `secure_app/register.php` | (A) CSRF, validation, uniqueness check, `password_hash()` |
| `secure_app/dashboard.php` | (A) Protected page, all user data escaped |
| `secure_app/logout.php` | (A) POST + CSRF only, destroys the session |
| `secure_app/uploads_form.php` | (B) Upload form with CSRF token, list of uploaded files |
| `secure_app/uploads_handler.php` | (B) CSRF, size ≤ 2 MB, `finfo` MIME, extension must match, random name, metadata in `uploaded_files` |
| `secure_app/view_file.php` | (B) Serves a file only to logged-in users, 404 when missing |
| `secure_app/secure_uploads/.htaccess` | (B) Denies all direct access to uploaded files |
| `secure_app/audit/vulnerable.php.txt` | (C) The given vulnerable code, kept as `.txt` so it cannot run |
| `secure_app/audit/security_audit.md` | (C) All 17 vulnerabilities: lines, type, impact, fix |
| `secure_app/audit/secure_version.php` | (C) Same features (search, login, bio, avatar) with every issue fixed |
| `secure_app/includes/header.php`, `footer.php`, `style.css` | Layout and styles |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `setup.sql` in phpMyAdmin (the tables are created on the first page load).
3. Open http://localhost/INS306404/week-14/exercise/secure_app/login.php
4. Log in with **testuser / password123**.
5. Exercise C: http://localhost/INS306404/week-14/exercise/secure_app/audit/secure_version.php

## What I built
- **CSRF:** a 64-character token per session (`random_bytes(32)`), a hidden field in every POST form, checked with `hash_equals()` at the start of every POST handler. A missing or wrong token shows "Invalid form submission. Please try again." (403).
- **SQL injection:** PDO with `ATTR_EMULATE_PREPARES => false`; every query with input uses `?` placeholders.
- **XSS:** every value from the user or the database is printed with `e()`.
- **Login:** `password_verify()`, `session_regenerate_id(true)` and a new CSRF token after login, one generic error message.
- **Upload:** size, real MIME type with `finfo` (JPEG, PNG, GIF, WebP), extension must match the type, random hex name with our own extension, saved in `secure_uploads/` (blocked by `.htaccess`), served by `view_file.php` after a login check.
- **Headers:** `nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy`, `Content-Security-Policy`; `display_errors` is off.

## What I learned
- A CSRF token works because another website cannot read it, even though the browser sends our cookies.
- `$_FILES['type']` comes from the browser, so the real type must be read from the file with `finfo`.
- Storing uploads where the browser cannot reach them, and serving them through PHP, also lets the app check who is logged in.

## Problems and how I solved them
- A file bigger than `post_max_size` empties `$_POST`, so the CSRF check would fail with a confusing message. The handler checks this first and says the file is too large.
- A PNG renamed to `.gif` passed the MIME check, so the extension now has to match the detected type.
- Logout as a plain link could be triggered by another site, so it is a POST form with the token.

## Tested
Login without token → error; wrong password and `testuser' -- ` → generic error; valid login → session id changes; register validation, duplicates, valid account (hash `$2y$`); upload of a real PNG (random name), PHP file renamed `.png` (rejected, `text/x-php`), PNG named `.gif` (rejected), 3 MB file (rejected), bad token (rejected); `view_file.php` serves the image, redirects guests, 404 for unknown id. Exercise C: XSS in search, bio and file name shown as text; `' OR 1=1 -- ` returns nothing; SQL in the bio saved as plain text; POST without token → 403.

## Demo video
Video: TODO
