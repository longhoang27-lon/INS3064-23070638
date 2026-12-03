# Week 05 — Homework 05: University Queries

## Task
Write exactly 10 documented queries against the Homework 04 `university_db`, from a basic `SELECT` to a JOIN across 3+ tables.

## Files
| File | Purpose |
|---|---|
| `university_queries.sql` | 10 queries, each with a title, description and expected output |

## How to run
1. Import `week-04/homework/university_db.sql` first.
2. Run `university_queries.sql` in the phpMyAdmin SQL tab.

## What I built
1. All semesters (basic `SELECT`)
2. Students with GPA > 3.5 (comparison, alias)
3. 3+ credit courses in IT or Electronics (`AND` / `OR` with brackets)
4. Students ranked by GPA (`ORDER BY` two columns)
5. Top 3 grades (`LIMIT`)
6. Instructors whose name contains "Thị" (`LIKE`)
7. Number of courses and total credits (`COUNT`, `SUM`)
8. Courses with an average grade ≥ 8.0 (`GROUP BY` + `HAVING`)
9. Courses with their instructor (2-table `JOIN`)
10. Full enrollment report (4-table `JOIN`)

## What I learned
- Writing the expected result before running a query helps catch mistakes.
- Brackets change how `AND` and `OR` are evaluated.

## Problems and how I solved them
- Query 3 needs brackets around the `OR` part: without them `AND` is evaluated first and courses from the wrong department would appear.

## Demo video
[Homework 05 demo](https://www.youtube.com/watch?v=n0-LjZMq82M)
