# Week 04 — Homework 04: University Database

## Task
Design and create `university_db` for course registration: departments, instructors, students, courses, semesters and enrollments, with realistic Vietnamese sample data.

## Files
| File | Purpose |
|---|---|
| `university_db.sql` | Schema (6 tables) and sample data |

## How to run
1. Start MySQL in XAMPP and open http://localhost/phpmyadmin.
2. Import `university_db.sql` (or paste it in the SQL tab). It drops and recreates `university_db`.

## What I built
- 6 InnoDB tables with `PRIMARY KEY` + `AUTO_INCREMENT` on every table.
- `UNIQUE` on codes and emails, `ENUM` for gender, `DECIMAL(3,2)` GPA with `CHECK (0–4)`, `DECIMAL(4,2)` grade with `CHECK (0–10)`, `credits > 0`.
- Foreign keys with `ON DELETE` / `ON UPDATE` actions; `enrollments` links student, course and semester and has a `UNIQUE (student_id, course_id, semester_id)`.
- 5 rows in each main table and 10 enrollments; column `COMMENT`s describe every field.

## What I learned
- How a junction table (`enrollments`) turns a many-to-many relationship into two one-to-many ones.
- Choosing `DECIMAL` instead of `FLOAT` for grades so values stay exact.

## Problems and how I solved them
- A child row needs an existing parent row, so the sample data is inserted in dependency order: departments → instructors → students → courses → semesters → enrollments.

## Demo video
[Homework 04 demo](https://www.youtube.com/watch?v=3P-rrDLYR-Y)
