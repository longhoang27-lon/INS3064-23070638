# Week 03 — Homework 03: Registration and Survey

## Task
A three-page flow — register → survey → summary — with server-side validation and the data carried between pages in the session.

## Files
| File | Purpose |
|---|---|
| `register.php` | Registration form (name, email, password, confirm, age 10–100, gender); stores data in `$_SESSION` |
| `survey.php` | Only reachable after registering; language, experience level, at least one interest |
| `summary.php` | Shows everything (escaped), thanks the user by name, "Start Over" destroys the session |
| `style.css` | Shared style for the three pages |

## How to run
1. Start Apache in XAMPP.
2. Open http://localhost/INS306404/week-03/homework/register.php and go through the three steps.

## What I built
- `register.php` posts to itself, shows an error under each wrong field and keeps the entered values (never the passwords).
- On success the data goes into `$_SESSION['registration']` and `header('Location: survey.php')` moves on.
- `survey.php` and `summary.php` redirect back to `register.php` if the session data is missing.
- Interests are checkboxes named `interests[]`, so PHP receives an array; at least one is required.
- "Start Over" is a POST button that clears `$_SESSION` and calls `session_destroy()`.

## What I learned
- `session_start()` must be the first thing in every page, before any output.
- `header()` fails if anything was printed before it, so all logic is at the top.
- The password is only checked, never stored in the session.

## Problems and how I solved them
- Checkbox values could be faked, so I keep only values that are in my own list (`array_intersect`).

## Demo video
Video: TODO
