# Week 02 — Exercise 02: Programming with PHP

## Task
Practise variables, operators, conditions, loops and functions: a BMI calculator (A), a 2–9 multiplication table (B) and the prime numbers from 1 to 100 (C, bonus).

## Files
| File | Purpose |
|---|---|
| `bmi.php` | Exercise A — BMI from height and weight, classified with `if / elseif / else`, plus a test-case table (bonus) |
| `multiplication.php` | Exercise B — nested `for` loops build an HTML table, striped rows, highlighted multiples of 10 and perfect squares (bonus) |
| `primes.php` | Exercise C (bonus) — `isPrime()`, 5-column grid, total count, twin primes in red |

## How to run
1. Start Apache in XAMPP.
2. Open http://localhost/INS306404/week-02/exercise/bmi.php, http://localhost/INS306404/week-02/exercise/multiplication.php and http://localhost/INS306404/week-02/exercise/primes.php

## What I built
- BMI = weight / height², rounded with `round($bmi, 2)`; four test cases cover all four categories.
- The multiplication table is built as one HTML string: the outer loop is the rows (1–10), the inner loop the factors (2–9).
- `isPrime()` only checks divisors up to `sqrt($n)`; the page finds the 25 primes below 100.

## What I learned
- Nested loops and how to build HTML with string concatenation.
- Why checking up to the square root is enough for a prime test.
- Putting logic in a function so it can be reused for many inputs.

## Problems and how I solved them
- Zebra striping and the highlight colours clashed, so the highlight classes use `!important` to win over the row colour.

## Demo video
Video: TODO
