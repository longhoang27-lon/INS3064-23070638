# Week 09 — Exercise 09: Error Handling and Debugging

## Task
Process a registration form inside `try / catch / finally` (A), use two custom exception classes in a small controller (B) and write a reusable file logger with levels (C, bonus).

## Files
| File | Purpose |
|---|---|
| `safe_form.php` | Exercise A — every check throws an `Exception`; one `catch` shows it, `finally` always prints "Processing attempt completed" |
| `custom_exceptions.php` | Exercise B — `ValidationException` (field errors array), `DatabaseException` (failed SQL), `UserRegistrationController` |
| `error_logger.php` | Exercise C (bonus) — `ErrorLogger` class (INFO / WARNING / ERROR) used by the form, last 5 entries shown colour-coded |
| `logs/.htaccess` | Blocks web access to `logs/app.log` (the log itself is not committed) |

## How to run
1. Start Apache in XAMPP.
2. Open http://localhost/INS306404/week-09/exercise/safe_form.php, http://localhost/INS306404/week-09/exercise/custom_exceptions.php and http://localhost/INS306404/week-09/exercise/error_logger.php
3. Test inputs: empty form, password `123`, username `admin`, `error_test` (A, C) or `db_error_test` (B).

## What I built
- **A:** checks in order — all fields, email, length ≥ 8, passwords match, "admin" already taken, simulated save failure for `error_*`; the form keeps username and email.
- **B:** `validate()` collects all field errors before throwing once; `register()` does not catch, so the page has separate `catch` blocks for `ValidationException`, `DatabaseException` and `Exception`.
- **C:** `write()` appends `[Y-m-d H:i:s] [LEVEL] message` with `FILE_APPEND | LOCK_EX`, creates `logs/` if needed; validation failures are WARNING, the simulated database failure is ERROR.

## What I learned
- More specific `catch` blocks must come before `catch (Exception $e)`.
- A custom exception can carry extra data (an errors array, the failed query) through its own methods.

## Problems and how I solved them
- The log must not be readable in the browser, so `logs/.htaccess` denies all requests (tested: 403 Forbidden).
- Line breaks inside a message could fake extra log lines, so they are replaced with spaces before writing.

## Demo video
Video: TODO
