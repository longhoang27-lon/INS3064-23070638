# Week 06 — Exercise 06: Database Design

## Task
Design and create a blog database (A), an e-commerce database (B) and normalise a flat table into 3NF (C, bonus).

## Files
| File | Purpose |
|---|---|
| `session06_exercise.sql` | `blog_db`, `ecommerce_db` and `normalize_db` with comments explaining each design choice |

## How to run
1. Start MySQL in XAMPP and open phpMyAdmin.
2. Import `session06_exercise.sql` (it drops and recreates the three databases).

## What I built
- **A — blog_db:** `blog_users`, `categories`, `posts`, `comments`, `tags` and the junction `post_tags` with a composite PK `(post_id, tag_id)`. Posts are deleted with their author (`CASCADE`); deleting a category sets `posts.category_id` to `NULL`.
- **B — ecommerce_db:** `customers` (unique email), `categories` with a self-referencing `parent_id`, `products` (`DECIMAL(10,2)` price), `orders` (status `ENUM`, indexes on customer and status) and `order_items` whose `unit_price` stores the price at the time of purchase.
- **C — normalize_db:** the flat `raw_student_courses` table is split into `students`, `instructors`, `courses` and `enrollments` with `INSERT … SELECT DISTINCT`; a 4-table JOIN rebuilds the original 5 rows.

## What I learned
- 2NF removes partial dependencies on part of a composite key; 3NF removes transitive dependencies (course → instructor → instructor email).
- `unit_price` in `order_items` is not redundancy: it must stay the same even if the product price changes.

## Problems and how I solved them
- `courses` needs the new `instructor_id`, so I looked it up by joining on the instructor email while copying the data.

## Demo video
Video: TODO
