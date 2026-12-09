# Week 10 — Homework 10: Contact Manager

## Task
A contact manager with full CRUD on MySQL using PDO and prepared statements: list with search and sorting, add, edit, delete with confirmation, and flash messages.

## Files
| File | Purpose |
|---|---|
| `contact_manager/setup.sql` | Creates `contact_manager` and the `contacts` table with 6 sample contacts |
| `contact_manager/config.php` | PDO connection (constants, `ERRMODE_EXCEPTION`, `FETCH_ASSOC`), session, helpers, shared validation |
| `contact_manager/index.php` | List: total count, search by name or email, sortable columns, zebra rows, Edit / Delete |
| `contact_manager/add.php` | Add form with validation (name required, valid and unique email), sticky values |
| `contact_manager/edit.php` | Edit by `?id=`, same validation, "Contact not found" for a wrong id |
| `contact_manager/delete.php` | GET = confirmation page with the details, POST = real delete |
| `contact_manager/header.php`, `footer.php` | Shared layout; the header shows and clears the flash message |
| `contact_manager/form.php` | Form fields shared by add and edit |
| `contact_manager/style.css` | Navigation, table, forms, buttons, flash messages, confirmation box, mobile layout |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `contact_manager/setup.sql` in phpMyAdmin.
3. Open http://localhost/INS306404/week-10/homework/contact_manager/

## What I built
- Every query uses a prepared statement; sorting uses a whitelist of column names because column names cannot be bound as parameters.
- Email must be valid (`FILTER_VALIDATE_EMAIL`) and unique — on edit the current contact is excluded from the check.
- Group is a dropdown (Family, Friends, Work, Other, General) and is validated against the same list on the server.
- Flash messages use `$_SESSION['message']` and `$_SESSION['message_type']` (success / error / warning) and are cleared after being shown once.
- All output goes through `htmlspecialchars()` (tested with a `<script>` name: it is shown as text).

## What I learned
- Separating the connection (`config.php`) and the layout (`header.php` / `footer.php`) avoids repeating code in every page.
- Post/Redirect/Get stops the browser from re-sending a form on refresh.

## Problems and how I solved them
- Searching in two columns with one named placeholder is not allowed with native prepared statements, so the value is bound twice (`:search_name`, `:search_email`).
- A second POST for an already deleted contact shows a warning instead of an error page.

## Demo video
[Homework 10 demo](https://youtu.be/fnnUSleiG9s)
