# Week 03 — Exercise 03: Dynamic Websites and Forms

## Task
Build three self-posting forms: a validated contact form (A), a calculator with a dropdown (B) and a login form that locks after 3 failed attempts (C, bonus).

## Files
| File | Purpose |
|---|---|
| `contact.php` | Exercise A — name, email, phone, message; `filter_var`, `preg_match`, sticky values, green/red boxes |
| `calculator.php` | Exercise B — two numbers + operation (+ − × ÷), `is_numeric()`, division by zero, result as an equation |
| `login.php` | Exercise C (bonus) — admin / 123456, attempt counter in the session, lock after 3 failures, Reset Attempts |

## How to run
1. Start Apache in XAMPP.
2. Open http://localhost/INS306404/week-03/exercise/contact.php, http://localhost/INS306404/week-03/exercise/calculator.php and http://localhost/INS306404/week-03/exercise/login.php

## What I built
- Contact form: every rule from the sheet (name ≥ 2 chars, valid email, 10–11 digit phone, message ≥ 10 chars); errors are listed at the top and under each field.
- Calculator: started from my first draft calculator and extended it — text inputs, the dropdown keeps its selection, output like `15 + 7 = 22`.
- Login: `$_SESSION["attempts"]` counts failures; after 3 the inputs and button are disabled.

## What I learned
- The form posts to the same file, so the PHP logic must run before the HTML.
- `filter_var($email, FILTER_VALIDATE_EMAIL)` and `preg_match('/^[0-9]{10,11}$/', $phone)`.
- Sessions keep a value between requests from the same browser.

## Problems and how I solved them
- A user could still post to a locked login form with a tool, so the lock is checked on the server before the password is checked, not only by disabling the inputs.

## Demo video
Video: TODO
