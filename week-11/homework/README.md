# Week 11 — Homework 11: OOP MVC Contact Manager

## Task
Refactor the Homework 10 contact manager into an object-oriented MVC application with a front controller, a Router, an abstract Model, a Singleton database class and class autoloading.

## Files
| File | Purpose |
|---|---|
| `contact_manager/public/index.php` | Front controller: starts the session, registers the autoloader, sends the route to the Router |
| `contact_manager/public/css/style.css` | Styles (same look as Homework 10) |
| `contact_manager/config/database.php` | Database settings returned as an array |
| `contact_manager/app/core/Database.php` | Singleton PDO connection (private constructor, `getInstance()`) |
| `contact_manager/app/core/Router.php` | Maps `?route=` to a controller method, 404 for unknown routes |
| `contact_manager/app/models/Model.php` | Abstract base model that holds the shared PDO object |
| `contact_manager/app/models/ContactModel.php` | All contact queries (all, find, create, update, delete, emailExists) and validation |
| `contact_manager/app/controllers/ContactController.php` | Actions index, create, store, edit, update, delete; renders views, redirects with flash messages |
| `contact_manager/app/views/layout.php` | Shared page layout with navigation and flash message |
| `contact_manager/app/views/contacts/*.php` | index, create, edit, delete confirmation, not found, shared `_form.php` |
| `contact_manager/app/helpers.php` | `e()` escaping helper |
| `contact_manager/setup.sql` | Same database as Homework 10 |
| `contact_manager/README.md` | Setup steps and architecture explanation |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `contact_manager/setup.sql` in phpMyAdmin (skip if the Homework 10 database already exists).
3. Open http://localhost/INS306404/week-11/homework/contact_manager/public/

## What I built
- The same features as Homework 10 (search, sort, add, edit, delete with confirmation, flash messages), now split into Model, View and Controller.
- No class file is required by hand: `spl_autoload_register` maps the namespace to the folder.
- One PDO connection per request through the Singleton `Database::getInstance()`.
- Delete only happens on POST; a GET request only shows the confirmation page.
- Wrong ids and unknown routes return a 404 page.

## What I learned
- Each layer has one job: the model talks to the database, the view only prints HTML, the controller connects them.
- A front controller means there is only one public entry point, so `app/` and `config/` are never opened directly.

## Problems and how I solved them
- Helper functions cannot be autoloaded (only classes), so `app/helpers.php` is required once in `public/index.php`.
- Views need variables from the controller: `render()` uses `extract()` and then includes the layout, which includes the view file.

## Tested
List, search, sort, add (valid, invalid, duplicate email), edit, update, delete (GET shows confirmation, POST deletes), wrong id (404), unknown route (404).

## Demo video
[Homework 11 demo](https://youtu.be/UPk1jlXFIWE)
