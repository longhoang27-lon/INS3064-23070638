# Week 10 — Exercise 10: PHP with MySQL

## Task
Connect to MySQL with PDO and list products (A), build a single-file CRUD routed by `?action=` (B), and add pagination and search (C, bonus).

## Files
| File | Purpose |
|---|---|
| `setup.sql` | Creates `store_db` with 15 products (script from the sheet) |
| `connect_read.php` | Exercise A — PDO in `try / catch`, products sorted by name, prices with `number_format` |
| `session10_exercise.php` | Exercises B + C — list / add / edit / delete, 10 per page, search by name |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `setup.sql` in phpMyAdmin.
3. Open http://localhost/INS306404/week-10/exercise/connect_read.php and http://localhost/INS306404/week-10/exercise/session10_exercise.php

## What I built
- Router at the top of the file: `list` (default), `add`, `edit` (needs `id`), `delete` (POST only).
- Add/Edit share one validation function (name required, price ≥ 0, whole-number stock) and show errors next to the fields.
- Every query is a prepared statement with named placeholders; after a change the page redirects with a flash message.
- Search uses `LIKE :search`; a separate `COUNT(*)` query gives the total, then `LIMIT :offset, :perPage`; links keep the search term; "Showing X–Y of Z products".

## What I learned
- Why delete must be a POST request (a link or a crawler must not delete data).
- `LIMIT` parameters must be bound as integers (`PDO::PARAM_INT`).

## Problems and how I solved them
- A page number past the end showed an empty table, so the current page is limited to the last page.

## Demo video
Video: TODO
