# Week 05 — Exercise 05: Introduction to SQL

## Task
Practise CRUD (A), sorting / pagination / aggregates (B) and business reports with `CASE` and ranking (C, bonus) on `shop_db`.

## Files
| File | Purpose |
|---|---|
| `session05_exercise.sql` | Setup of `shop_db`, then Exercises A, B and C |

## How to run
1. Start MySQL in XAMPP and open phpMyAdmin.
2. Import `session05_exercise.sql`. The first block rebuilds `shop_db` with 4 categories, so the file runs from top to bottom.

## What I built
- **A:** insert 10 products; `WHERE` with `>`, `=`, `BETWEEN`, `LIKE '%Pro%'`, `IN (1, 4)`; raise the iPhone 15 price by 10 %; deactivate and then delete low-stock products (9 products remain).
- **B:** 11 queries — sorting, top 5, page 2 with `LIMIT 3 OFFSET 3`, pattern search, `COUNT / AVG / MIN / MAX / SUM` per category, `HAVING`.
- **C:** 6 reports — inventory value, stock status with `CASE`, rank inside each category (session variables, and the same with `ROW_NUMBER()`), price ranges, a category dashboard with `LEFT JOIN`, top 3 by inventory value.

## What I learned
- `UPDATE` and `DELETE` without `WHERE` would change every row, so I always run the matching `SELECT` first.
- Session variables depend on the row order, so the rows must be sorted in a derived table first.

## Problems and how I solved them
- Ordering the dashboard by the formatted text `'$1,234.00'` sorts alphabetically, so I order by the numeric `SUM()` instead.

## Demo video
Video: TODO
