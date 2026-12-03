# Week 07 — Exercise 07: Advanced SQL

## Task
On the sheet's `shop_db` (customers, categories, products, orders, order_items): 6 JOIN queries (A), 5 aggregate reports (B) and 2 complex queries (C, bonus).

## Files
| File | Purpose |
|---|---|
| `session07_exercise.sql` | Setup script from the sheet, then all queries with comments |

## How to run
1. Start MySQL in XAMPP and open phpMyAdmin.
2. Import `session07_exercise.sql` (the setup at the top recreates `shop_db` with the sample data).

## What I built
- **A:** orders with customer (INNER JOIN, 10 rows), products with category (LEFT JOIN), categories with no products (Toys), order lines with line totals, order count per customer (Giang Vo = 0), products never ordered.
- **B:** revenue by category, top 5 customers, average order value (derived table), monthly revenue (`DATE_FORMAT`), categories with average price > $50 (`HAVING`).
- **C:** month-over-month growth with a CTE and `LAG()`, and customers who bought from every category (double `NOT EXISTS`, plus a `GROUP BY … HAVING` version).

## What I learned
- A filter on the right table of a LEFT JOIN belongs in `ON`, otherwise it turns into an INNER JOIN.
- "Bought from every category" is a division problem: there must be no category without a purchase.

## Problems and how I solved them
- I decided that **cancelled orders are not revenue** and wrote this at the top of the file. Because of that my numbers differ a little from the "approximate" outputs on the sheet (for example September = 1390.00).
- Every product in the sample data was ordered at least once, so the "never ordered" query correctly returns an empty result.

## Demo video
Video: TODO
