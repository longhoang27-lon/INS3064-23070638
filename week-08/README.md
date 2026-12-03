# Week 08 — Review and Midterm

Midterm week: there is no graded homework and no exercise submission this week.

## What I reviewed
- **PHP (Weeks 1–3):** variables and arrays, `if / elseif / else`, loops, functions, forms with `$_POST` / `$_GET`, server-side validation, `htmlspecialchars()`, sessions and redirects.
- **SQL (Weeks 4–7):** `CREATE TABLE` with keys and constraints, CRUD, `ORDER BY` / `LIMIT`, aggregates with `GROUP BY` / `HAVING`, `INNER` vs `LEFT JOIN`, subqueries and views, normalisation to 3NF.
- **PHP + MySQL:** connecting with PDO and prepared statements (preview of Week 10).

## Key things I learned
- Most bugs in forms come from trusting input: validate on the server and escape on output.
- Drawing the ERD first makes the `CREATE TABLE` statements much easier to write.
- `LEFT JOIN` + `COUNT(column)` is the way to include rows that have zero matches.
