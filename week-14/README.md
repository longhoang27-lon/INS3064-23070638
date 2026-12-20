# Week 14 — Security Methods

| Assignment | Folder | Video |
|---|---|---|
| Homework 14 — Security audit of the Product Management System | [homework](homework) | TODO |

## Key things I learned
- Every POST form needs a CSRF token that is checked on the server with `hash_equals()`.
- All output is escaped with `htmlspecialchars()`, and all SQL uses prepared statements.
- Security headers, login rate limiting and multi-step upload checks add more layers of defence.
