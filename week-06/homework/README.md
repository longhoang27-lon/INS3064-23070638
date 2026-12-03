# Week 06 — Homework 06: Bookstore ERD and Schema

## Task
Design an online bookstore database in 3NF: a text ERD plus a SQL script with 10 tables, constraints and sample data.

## Files
| File | Purpose |
|---|---|
| `bookstore_erd.md` | Text ERD: diagram, relationships with cardinality and ON DELETE rules, every entity with PK/FK/UQ |
| `bookstore_db.sql` | 3NF explanation, 10 tables and sample data |

## How to run
1. Start MySQL in XAMPP and open phpMyAdmin.
2. Import `bookstore_db.sql`. It creates `bookstore_db` if needed and drops/recreates the tables.

## What I built
- Tables: authors, publishers, categories (self-referencing), books, book_authors (M:N), book_categories (M:N), customers, orders, order_items, reviews.
- Constraints: `UNIQUE` ISBN and email, `CHECK` rating 1–5, price > 0, stock ≥ 0, defaults for status and timestamps, `utf8mb4` InnoDB tables.
- `order_items.subtotal` is a generated column (`quantity * unit_price`).
- Sample data: 8 books, 7 authors, 5 publishers, 6 categories, 5+ customers, 6+ orders with 13 order items and 10 reviews.

## What I learned
- Where the FK goes in a 1:N relationship (the "many" side) and how a junction table solves M:N.
- How to explain 1NF, 2NF and 3NF with examples from my own tables.

## Problems and how I solved them
- Deleting a publisher that still has books should not be possible, so `books.publisher_id` uses `ON DELETE RESTRICT`.

## Demo video
[Homework 06 demo](https://www.youtube.com/watch?v=RF5PBvLm4oE)
