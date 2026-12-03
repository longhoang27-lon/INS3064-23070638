# Week 04 — Exercise 04: Introduction to MySQL

## Task
Create three small databases with SQL: `student_management` (A), `shop_db` (B) and `library_db` (C, bonus), with keys, constraints and sample data.

## Files
| File | Purpose |
|---|---|
| `session04_exercise.sql` | Exercises A, B and C in one script (the file name used on the sheet) |

## How to run
1. Start MySQL (and Apache for phpMyAdmin) in XAMPP.
2. Open http://localhost/phpmyadmin → **Import** (or the SQL tab) → run `session04_exercise.sql`.
3. The script drops and recreates the three databases, so it can be run again at any time.

## What I built
- **A:** `classes` and `students`; email `UNIQUE`, gender `ENUM('Male','Female','Other')`, FK `class_id` with `ON DELETE SET NULL`, 2 classes and 5 students.
- **B:** `categories` and `products`; price `DECIMAL(10,2)`, `stock_qty DEFAULT 0`, `is_active TINYINT(1)`, `updated_at … ON UPDATE CURRENT_TIMESTAMP`, `CHECK` on price and stock, 4 categories and 8 products.
- **C:** `books`, `members` and `borrowings`; `isbn UNIQUE`, total vs available copies with a `CHECK`, both FKs `ON DELETE RESTRICT`, status `ENUM('borrowed','returned','overdue')`, nullable `return_date`; 5 books, 3 members, 5 borrowings.
- `DESCRIBE` after every table to check the structure.

## What I learned
- The parent table must be created (and filled) before the child table that references it.
- `SET NULL` keeps the child row, `RESTRICT` blocks the delete, `CASCADE` deletes the children too.

## Problems and how I solved them
- Running the script twice failed at first, so every database starts with `DROP DATABASE IF EXISTS`.

## Demo video
Video: TODO
