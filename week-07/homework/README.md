# Week 07 — Homework 07: Bookstore Queries

## Task
Write 10 advanced queries (JOINs, GROUP BY, subqueries, a view and a monthly report) against the Homework 06 `bookstore_db`.

## Files
| File | Purpose |
|---|---|
| `bookstore_queries.sql` | 10 numbered queries, each with a plain-English comment and the expected output |

## How to run
1. Import `week-06/homework/bookstore_db.sql` first.
2. Run `bookstore_queries.sql` in the phpMyAdmin SQL tab.

## What I built
1. Books with authors (JOIN)
2. Order details with line totals, newest first
3. Books with publisher and categories (4-table JOIN, `GROUP_CONCAT`)
4. Sales by book (`GROUP BY`, cancelled orders excluded in `ON`)
5. Customer order summary including customers with no orders (LEFT JOIN)
6. Books above the average price (subquery)
7. Best-selling author with ties (subquery, no `LIMIT`)
8. Customers with more than 2 reviews rated ≥ 3 (`HAVING`)
9. `CREATE VIEW v_book_sales_summary` + `SELECT` from it
10. Monthly revenue for the current year including empty months (`UNION ALL` month table + LEFT JOIN)

## What I learned
- Explicit JOIN syntax, meaningful aliases and no `SELECT *`.
- Aggregating in separate subqueries before joining avoids multiplying rows.

## Problems and how I solved them
- Joining order items and reviews to books in one query would multiply the rows (every sale × every review), so the view computes sales and reviews in two separate derived tables and then joins them.

## Demo video
[Homework 07 demo](https://www.youtube.com/watch?v=Y41j-3gxeI8)
