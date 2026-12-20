# Week 13 — Cookies and Sessions

| Assignment | Folder | Video |
|---|---|---|
| Exercise 13 (login, remember me, role-based access) | [exercise](exercise) | [Exercise 13 demo](https://youtu.be/X7D9pNyimjE) |
| Homework 13 — Login for the Product Management System | [homework](homework) | [Homework 13 demo](https://youtu.be/YIQPaJgxYak) |

## Key things I learned
- Passwords are stored with `password_hash()` and checked with `password_verify()`, never with MD5 or SHA1.
- `session_regenerate_id(true)` on login, plus safe session cookie flags, protects the session.
- A remember-me cookie holds a random token; only its SHA-256 hash is stored in the database and it is cleared on logout.
