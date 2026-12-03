# Week 09 — Homework 09: Robust Calculator

## Task
A calculator that never shows raw PHP errors: custom exceptions for each kind of mistake, an error log file and a calculation history in the session.

## Files
| File | Purpose |
|---|---|
| `calculator.php` | Form, validation, three custom exception classes, logging, session history |
| `.htaccess` | Denies web access to `calculator_errors.log` |

The log file `calculator_errors.log` is created next to `calculator.php` and is not committed (`.gitignore`).

## How to run
1. Start Apache in XAMPP.
2. Open http://localhost/INS306404/week-09/homework/calculator.php
3. Try `10 / 3`, `10 / 0`, `abc + 5`, `7 % 0` and `99999 ** 99999`.

## What I built
- Operators `+ - * / % **` from a whitelist, sticky form values, Calculate and Clear History buttons.
- `InvalidInputException` (empty or non-numeric input), `InvalidOperatorException`, `DivisionByZeroException` (division and modulo by zero), PHP's own `OverflowException` for results that become `INF`, and a final catch-all.
- Every caught error is written as `[YYYY-MM-DD HH:MM:SS] ExceptionType: message | Input: "a op b" | IP: ...`.
- Successful results go into `$_SESSION['history']` and are shown newest first; division always shows 4 decimals.

## What I learned
- PHP does not throw on overflow — it silently returns `INF`, so the result has to be checked with `is_infinite()`.
- Keeping user messages friendly while logging the technical details separately.

## Problems and how I solved them
- Line breaks in the input could fake extra lines in the log, so they are removed before writing.
- `0 ** -1` is also a division by zero, so it is caught as `DivisionByZeroException`.

## Demo video
[Homework 09 demo](https://www.youtube.com/watch?v=xbQuouL-LZU)
