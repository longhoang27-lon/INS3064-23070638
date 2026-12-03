# Week 01 — Exercise 01: Introduction to PHP

## Task
Write my first PHP files: output text with `echo`/`print` (A), build a personal info page that mixes PHP and HTML (B), and greet the visitor according to the time of day (C, bonus).

## Files
| File | Purpose |
|---|---|
| `hello.php` | Exercise A — `echo` and `print`, single-line and multi-line comments |
| `personal.php` | Exercise B — name, age and hobbies in PHP variables, `foreach` list, current date and time |
| `greeting.php` | Exercise C (bonus) — greeting and background colour chosen from `date("G")` |

## How to run
1. Start Apache in XAMPP.
2. Open:
   - http://localhost/INS306404/week-01/exercise/hello.php
   - http://localhost/INS306404/week-01/exercise/personal.php
   - http://localhost/INS306404/week-01/exercise/greeting.php (add `?hour=20` to test another time of day)

## What I built
- `hello.php` prints two sentences, one with `echo` and one with `print`, with a comment above each line.
- `personal.php` is a styled HTML5 card. The data lives in `$name`, `$age` and the `$hobbies` array; the hobbies are printed as a `<ul>` with `foreach`.
- `greeting.php` uses `if / elseif / else` on the hour to pick Good Morning / Afternoon / Evening / Night and changes the background colour (bonus).

## What I learned
- The difference between `echo` (can take several values) and `print` (one value, returns 1).
- How to switch between HTML and PHP inside one file.
- `date_default_timezone_set()` is needed, otherwise the server time may not be Vietnam time.

## Problems and how I solved them
- The greeting can only be tested at the current hour, so I added an optional `?hour=` parameter (checked with `ctype_digit`) to test all four branches.

## Demo video
Video: TODO
