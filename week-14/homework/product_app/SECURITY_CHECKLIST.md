# Security Checklist — Product Management System

Homework 14 · Pham Hoang Long · 23070638 · every ticked item points to real code.

## 1. CSRF Protection
- [x] Token generated per session — `app/core/Csrf.php` `token()`: `bin2hex(random_bytes(32))` in `$_SESSION['csrf_token']`
- [x] New token after login — `Auth::login()` calls `Csrf::regenerate()`
- [x] Token embedded in all forms — `<?= \App\Core\Csrf::field() ?>` in all 11 POST forms:
  login, register, logout (layout), profile, change password, product create / edit / delete, category create / edit / delete
- [x] Token validated on all POST requests — `Router::dispatch()` calls `Csrf::verifyRequest()` before any controller runs; compared with `hash_equals()`
- [x] Missing or invalid token → `403 Forbidden` page (`Controller::forbidden()`, `app/views/forbidden.php`)

## 2. XSS Prevention
- [x] All output escaped with `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')` through the `e()` helper (`app/helpers.php`)
- [x] Numbers printed with `(int)` casts; CSS classes only come from fixed strings
- [x] Files audited: `layout.php`, `forbidden.php`, `not_found.php`, `auth/login.php`, `auth/register.php`, `user/profile.php`, `user/change-password.php`, `products/index.php`, `products/show.php`, `products/_form.php`, `products/create.php`, `products/edit.php`, `products/delete.php`, `categories/index.php`, `categories/_form.php`, `categories/create.php`, `categories/edit.php`, `categories/delete.php`
- [x] Checked places: table cells, form values, page title, flash and error messages, image `src` and `alt`, links
- [x] Tested: a product named `<script>alert('xss')</script>` is shown as text

## 3. SQL Injection Prevention
- [x] All queries use prepared statements with named parameters
- [x] `PDO::ATTR_EMULATE_PREPARES => false` — `app/core/Database.php`
- [x] `LIMIT` / `OFFSET` bound with `PDO::PARAM_INT`
- [x] The only built SQL piece is the `WHERE` in `ProductModel::filters()`: it joins fixed strings, user input goes only into the parameters
- [x] Models verified: `CategoryModel`, `ProductModel`, `UserModel`

## 4. Security Headers (`app/core/Security.php`, sent first in `public/index.php`)
- [x] X-Content-Type-Options: nosniff
- [x] X-Frame-Options: DENY
- [x] X-XSS-Protection: 1; mode=block
- [x] Referrer-Policy: strict-origin-when-cross-origin
- [x] Content-Security-Policy: `default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' https://cdn.jsdelivr.net` (the app has no inline scripts)
- [x] `X-Powered-By` removed

## 5. Rate Limiting (`app/core/RateLimiter.php`)
- [x] Max 5 failed logins per IP (`REMOTE_ADDR`) in 15 minutes, stored in `storage/ratelimit/<sha256 of IP>.json`
- [x] Lockout message "Too many login attempts. Please try again in X minute(s)." with HTTP 429; the password is not even checked while locked
- [x] "N attempt(s) left" shown after each failure
- [x] Counter resets on success (`$limiter->clear()`)
- [x] Old attempts are dropped on every read, so the files stay small

## 6. File Upload Security (`app/core/ImageUpload.php`)
- [x] Extension allowlist: jpg, jpeg, png, gif
- [x] Size limit 2 MB (`MAX_FILE_SIZE` field + server check)
- [x] MIME type validation with `finfo` (not `$_FILES['type']`), and it must match the extension
- [x] Image verification with `getimagesize()`
- [x] Randomized file names: `bin2hex(random_bytes(16)) . '.' . $ext`; `basename()` when deleting
- [x] Upload directory protected: `public/uploads/.htaccess` denies `.php`, `.phtml`, `.phar` and other scripts, no directory listing

## 7. Authentication Security
- [x] `password_hash()` with `PASSWORD_DEFAULT`, `password_verify()` on login
- [x] `session_regenerate_id(true)` on login
- [x] Session timeout: 30 minutes idle; user-agent check against session hijacking
- [x] Session cookie `HttpOnly`, `SameSite=Lax`, `Secure` on HTTPS, `use_strict_mode`
- [x] Remember-me tokens hashed (SHA-256) in the DB, rotated on use, cleared on logout, compared with `hash_equals()`
- [x] Logout is POST + CSRF token

## 8. Additional Measures
- [x] Error messages don't leak sensitive info: same message for wrong username or password; DB errors are logged, users see a short message
- [x] Database credentials in `config/database.php` (not in the code)
- [x] `display_errors = Off` at runtime (`Security::hideErrors()`), errors go to the log
- [x] `app/`, `config/`, `sql/` and `storage/` each have `.htaccess` with `Require all denied`
- [x] Delete actions only accept POST; GET only shows a confirmation page
