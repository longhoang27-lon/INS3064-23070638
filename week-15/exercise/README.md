# Week 15 — Exercise 15: jQuery and AJAX

## Task
(A) An accordion, tabs and a modal with jQuery. (B) A product list that is loaded, added to and deleted from with `$.ajax()` and a PHP JSON API. (C, bonus) Live search with a 300 ms debounce and highlighted matches.

## Files
| File | Purpose |
|---|---|
| `jquery_ui/index.html`, `jquery_ui/style.css` | (A) Accordion (one panel open, `active` class), tabs linked by `data-tab`, modal closed by X / OK / overlay / Escape with fade animations |
| `setup.sql` | Creates the empty `ajax_store` database |
| `ajax_app/config.php` | PDO connection, `products` table, 4 sample products, `sendJson()` helper |
| `ajax_app/api.php` | (B) `?action=list` (GET), `add` and `delete` (POST); validation; prepared statements; JSON with status codes |
| `ajax_app/search.php` | (C) `?q=` search with `LIKE` (prepared statement), returns `products`, `count`, `total`, `query` |
| `ajax_app/index.html` | (B + C) jQuery code: load, render cards, add form, delete with event delegation, debounced search, `<mark>` highlight |
| `ajax_app/style.css` | Styles |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Part A needs no database: http://localhost/INS306404/week-15/exercise/jquery_ui/index.html
3. Import `setup.sql` in phpMyAdmin, then open http://localhost/INS306404/week-15/exercise/ajax_app/index.html (the table and 4 products are created on the first request).

## What I built
- **Accordion:** a click closes the other panels with `slideUp()`, toggles its own with `slideToggle()` and toggles the `active` class.
- **Tabs:** each button's `data-tab` is the id of its panel; the first tab is active on load.
- **Modal:** `fadeIn()` / `fadeOut()`; a click on the overlay closes it only when `event.target` is the overlay itself (not the white box).
- **AJAX list:** `GET api.php?action=list` on page load with a loading text that is hidden in `.always()`. Cards are built from JSON; names are escaped with `escapeHtml()`.
- **Add:** `e.preventDefault()`, `POST api.php` with `action=add`; PHP errors (400) are shown in red; on success the form is reset and the list reloads.
- **Delete:** `$(document).on('click', '.btn-delete', ...)` (event delegation, because the buttons are created after the page loads), `confirm()`, then `POST action=delete`.
- **Live search:** `debounce()` waits 300 ms after the last key; "Searching..." shows during the request; "Showing X of Y products"; matches wrapped in `<mark>` after escaping; "No products found" when empty; an empty box shows all products.

## What I learned
- Event delegation is needed for elements that do not exist yet when the handler is attached.
- Highlighting must escape the text first and only then add `<mark>`, or a product name could inject HTML.
- Debounce turns "u", "us", "usb" into a single request.

## Problems and how I solved them
- The regex for highlighting broke on characters like `(` or `+`, so the query is passed through `escapeRegex()`.
- A `%` typed in the search matched everything, so `%` and `_` are escaped with `addcslashes()` before `LIKE`.
- A slow search could finish after a newer one, so the previous search request is aborted.

## Tested
API with curl: list; add via GET → 405; invalid add → 400 with 3 errors; valid add → 201; delete unknown id → 404; search "usb" → 2; unknown action → 400. Browser (Playwright): accordion one-at-a-time and `active` class; tabs; modal closes with Escape, overlay, X and stays open on inside click; list loads (5 cards), validation message, add (HTML in the name shown as text), typing "usb" sends ONE request, "Showing 3 of 6", 3 `<mark>` highlights, delete with confirm, "No products found", empty search shows all; no JavaScript errors.

## Demo video
Video: TODO
