# Week 02 — Homework 02: Grade Calculator

## Task
Process an array of students and their scores: compute average, highest, lowest and letter grade, sort by average and show a ranked, colour-coded HTML table.

## Files
| File | Purpose |
|---|---|
| `grade_calculator.php` | Data, functions and the ranked results table |

## How to run
1. Start Apache in XAMPP.
2. Open http://localhost/INS306404/week-02/homework/grade_calculator.php

## What I built
- 8 students (indexed array of associative arrays), each with 4–5 scores.
- Functions `calculateAverage()` (uses a `for` loop), `findHighest()`, `findLowest()` (use `foreach`) and `assignGrade()` (`if / elseif / else`, A–F).
- `usort()` sorts by average (highest first); equal averages share the same rank.
- Table columns: Rank, Name, Scores, Average, Highest, Lowest, Grade (green A … red F), plus a class summary.

## What I learned
- How to sort complex arrays with a callback and `<=>`.
- Rounding with `round(…, 1)` and printing with `number_format()`.
- Testing edge cases on purpose instead of only "normal" data.

## Problems and how I solved them
- Edge cases from the brief are in the data: identical scores (75, 75, 75, 75), a score of 0 and a perfect 100 on every test.
- `calculateAverage()` returns 0 for an empty list so it can never divide by zero.

## Demo video
Video: TODO
