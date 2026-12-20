# Week 13 — Exercise 13: Cookies and Sessions

## Task
Build a register/login system with sessions and a protected dashboard (A), add a secure "Remember Me" cookie with hashed tokens (B), and add role-based access control with an admin dashboard (C, bonus).

## Files
| File | Purpose |
|---|---|
| `setup.sql` | Creates the empty `auth_app` database (`config.php` creates the tables and seed users) |
| `auth_app/config.php` | Session, PDO, `users` and `remember_tokens` tables, seed users, helpers (`requireLogin`, `requireRole`, `loginUser`, `issueRememberToken`, `forgetRememberToken`) and auto-login from the cookie |
| `auth_app/register.php` | Exercise A — validation (username 3–30 `[A-Za-z0-9_]`, email, password ≥ 6, confirmation), unique checks, `password_hash()` |
| `auth_app/login.php` | Exercise A/B — `password_verify()`, session values, "Remember Me" checkbox |
| `auth_app/logout.php` | Exercise A/B — deletes the token row and the cookie, destroys the session |
| `auth_app/dashboard.php` | Exercise A/C — protected page with the user's account info; admins see a link to the admin dashboard |
| `auth_app/admin_dashboard.php` | Exercise C — `requireRole('admin')`, user list, user/admin counts, change roles |
| `auth_app/unauthorized.php` | Exercise C — 403 Forbidden page |
| `auth_app/includes/header.php`, `footer.php` | Shared layout; the nav shows the username and role when logged in |
| `auth_app/style.css` | Styles |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `setup.sql` in phpMyAdmin.
3. Open http://localhost/INS306404/week-13/exercise/auth_app/login.php
4. Accounts: **admin / admin123** (admin) and **student / student123** (user), or register a new one.

## What I built
- **A:** registration and login with `password_hash()` / `password_verify()`. Login stores `user_id`, `username` and `role` in the session after `session_regenerate_id(true)`. The dashboard redirects guests to the login page. The error message never says whether the username or the password was wrong.
- **B:** "Remember Me" creates `bin2hex(random_bytes(32))`. The cookie (`httponly`, `samesite=Lax`, `secure` on HTTPS, 30 days, path `/`) holds the raw token; `remember_tokens` stores only its SHA-256 hash with an expiry date. When there is no session, `config.php` looks up the hash, logs the user in, deletes the used token and issues a new one (rotation). Logout deletes the token row and the cookie.
- **C:** `requireRole('admin')` sends normal users to the 403 page. The admin dashboard lists all users with counts and lets the admin change other users' roles (not their own).

## What I learned
- Keeping remember-me tokens in their own table lets one user stay logged in on several browsers, and each token can expire or be deleted alone.
- Token rotation means a stolen cookie works at most once.

## Problems and how I solved them
- The first admin password must be hashed by PHP, so `config.php` inserts the seed users with `password_hash()` instead of putting a hash in the SQL file.
- An admin could remove their own admin role and lock everyone out, so changing your own role is blocked.

## Demo video
Video: [Exercise 13 demo](https://youtu.be/X7D9pNyimjE)
