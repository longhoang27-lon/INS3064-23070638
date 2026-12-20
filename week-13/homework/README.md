# Week 13 — Homework 13: Cookies and Sessions (login for the Product Management System)

## Task
Extend the Homework 12 product app with registration, login, sessions, a "Remember me" cookie, logout, protected routes, a profile page and a change-password page.

## Files
| File | Purpose |
|---|---|
| `product_app/sql/schema.sql` | Adds the `users` table (`remember_token` stores a hash) and a demo user `demo / password123` |
| `product_app/app/core/Auth.php` | Secure session start, `login()` with `session_regenerate_id(true)`, remember-me cookie and auto-login, `logout()` |
| `product_app/app/core/Router.php` | Each route has an access level (`auth` or `guest`) checked before the controller runs |
| `product_app/app/controllers/AuthController.php` | Login, register, logout |
| `product_app/app/controllers/UserController.php` | Profile (change email) and change password |
| `product_app/app/models/UserModel.php` | User queries: create, find by username or email, email/password updates, remember token |
| `product_app/app/views/auth/login.php`, `register.php` | Login and registration forms |
| `product_app/app/views/user/profile.php`, `change-password.php` | Profile and change-password pages |
| `product_app/app/views/layout.php` | Navigation changes for guests and logged-in users; logout is a POST button |
| `product_app/public/index.php` | Starts the session, tries the remember-me cookie, registers all routes |
| Everything else in `product_app/` | Homework 12 (products, categories, uploads, pagination), now behind the login |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `product_app/sql/schema.sql` in phpMyAdmin.
3. Open http://localhost/INS306404/week-13/homework/product_app/public/ and you are sent to the login page.
4. Log in with **demo / password123**, or register a new account.

## What I built
- **Register:** username (3–50 letters, numbers, `_`), email, password (at least 8 characters) and confirmation. Username and email must be unique. The password is saved with `password_hash($password, PASSWORD_DEFAULT)`. After success the user goes to the login page with a message.
- **Login:** username or email plus password, checked with `password_verify()`. The error message is the same for a wrong username and a wrong password. On success the session id is replaced with `session_regenerate_id(true)` and `user_id` and `username` are stored in `$_SESSION`.
- **Remember me:** `random_bytes(32)` creates a token. The cookie holds the raw token for 30 days with `httponly`, `samesite=Lax` and `secure` on HTTPS. The database stores only `hash('sha256', $token)`. On a later visit without a session, the cookie hash is looked up and the user is logged in again, and a new token replaces the used one.
- **Logout:** a POST button. It clears the token in the database, deletes the cookie, empties and destroys the session, and shows "You have been logged out".
- **Protected routes:** every product, category, profile and password route needs a login, and guests are sent to `login`. Logged-in users who open `login` or `register` are sent to the products.
- **Session safety:** strict mode, cookies only, `HttpOnly` and `SameSite=Lax` session cookie. The session also stores a hash of the browser's user agent: if another browser uses the same session id, the session is emptied. The session also ends after 30 minutes without activity.
- **Profile:** shows the username, email and registration date, and lets the user change the email (it must be valid and unused).
- **Change password:** the current password is checked with `password_verify()`. The new password must have at least 8 characters and match its confirmation, and it is saved hashed.

## What I learned
- `password_hash()` adds a random salt, so the same password gives a different hash each time. `password_verify()` knows how to compare them.
- A remember-me token is like a password, so the database keeps only its hash. A stolen database dump cannot be used to log in.
- `session_regenerate_id(true)` after login stops session fixation, where an attacker gives the victim a known session id before login.

## Problems and how I solved them
- `session_destroy()` also removes the flash message. After logout a new session is started, only to carry the "logged out" message.
- With a remember-me cookie but no session, the user is logged in again before the router runs, so protected routes work on the first request.
- A cookie with a wrong or old token is deleted right away, so the browser stops sending it.

## Tested
Guest → protected URL redirects to login; register (invalid, duplicate, valid); login (wrong, by username, by email); the session id changes on login; login/register redirect when logged in; profile email change (duplicate, valid); change password (wrong current, short, mismatch, valid); logout via GET ignored, via POST works; remember-me cookie flags, hash in DB, auto-login with only the cookie, token rotation, fake token rejected, token cleared on logout; same session from another user agent is refused.

## Demo video
[Homework 13 demo](https://youtu.be/YIQPaJgxYak)
