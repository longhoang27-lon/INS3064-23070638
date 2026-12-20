# Week 15 — Homework 15: jQuery and AJAX (AJAX Product Management System)

## Task
Make the Homework 14 product app dynamic with jQuery: JSON API endpoints in PHP, the product list loaded by AJAX, live search with a 300 ms debounce, a category filter, add (with image) and delete without reloading, a loading spinner, notifications and error handling.

## Files
| File | Purpose |
|---|---|
| `product_app/public/js/app.js` | All jQuery code: load list, debounce search, filter, modal add with `FormData`, delete with fade-out, spinner, notifications, error handling |
| `product_app/app/controllers/ApiController.php` | JSON endpoints `api/products` (GET / POST / DELETE) and `api/categories` (GET) with a consistent `{success, data/errors, message}` format |
| `product_app/app/core/Router.php` | `api/...` routes answer 401 / 403 / 404 in JSON |
| `product_app/app/core/Csrf.php` | Also accepts the token from the `X-CSRF-Token` header and checks DELETE requests |
| `product_app/app/core/Security.php` | CSP allows the jQuery CDN (`https://code.jquery.com`) |
| `product_app/app/models/ProductModel.php` | New `search()` for the API (prepared statements) |
| `product_app/app/views/products/index.php` | Search box, category filter, spinner, table body, add-product modal |
| `product_app/app/views/products/_product_row.php` | One row, used by the no-JavaScript fallback (app.js builds the same markup) |
| `product_app/app/views/layout.php` | CSRF meta tag, jQuery CDN with SRI, `js/app.js`, notification area |
| `product_app/public/css/style.css` | Spinner animation, notifications, modal |
| Everything else in `product_app/` | Homework 12–14 (products, categories, uploads, login, security) |

## How to run
1. Start Apache and MySQL in XAMPP.
2. Import `product_app/sql/schema.sql` in phpMyAdmin (database `product_app`).
3. Open http://localhost/INS306404/week-15/homework/product_app/public/ and log in with **demo / password123**.
4. Open DevTools (F12) → **Network** → filter **Fetch/XHR** to watch the AJAX requests.

## What I built
- On page load jQuery calls `GET api/products` and renders the JSON into the table with `buildRow()`. Values go in with `.text()` and `.attr()`, so product names cannot inject HTML.
- Typing in the search box starts a 300 ms timer (`clearTimeout` + `setTimeout`), so only one request is sent per pause. The category filter is sent together with the search text.
- "+ Add Product" opens a modal. The form is sent as `FormData` (`processData: false`, `contentType: false`), so the image is uploaded too. 400 errors are shown under each field; on 201 the new row fades in at the top.
- Delete asks with `confirm()`, sends `DELETE api/products&id=N` and fades the row out.
- A CSS spinner is shown while any request runs and hidden in `.always()`, so it also disappears after an error.
- Errors: network failure (status 0), 500, non-JSON answers and 404 show a notification; the list has a Retry button; 401 sends the user to the login page.
- `$.ajaxSetup` sends `X-Requested-With: XMLHttpRequest` and the CSRF token header on every request.

## What I learned
- Debouncing cuts the number of requests: typing "pro" sends one request, not three.
- `FormData` is the way to send a file with AJAX; jQuery must not turn it into a query string.
- A REST-style URL can do different things depending on the HTTP method, and the status code (200, 201, 400, 404) tells jQuery which callback runs.

## Problems and how I solved them
- The Homework 14 CSP only allowed jsDelivr, so the jQuery CDN would be blocked. `code.jquery.com` was added to `script-src`, and the script tag uses the official SRI hash.
- A slow older search could finish after a newer one and show wrong results, so the previous request is aborted with `.abort()`.
- The Router used to redirect guests to the login page, which is HTML; API routes now answer 401 in JSON so the JavaScript can react.

## Tested
API with curl: guest → 401; list, search `pro` + Audio (1 result), categories; POST without token → 403, invalid → 400 with errors, valid with image → 201; DELETE without token → 403, valid → 200 (image file removed), again → 404; PUT → 405; unknown endpoint → 404. Browser (Playwright): list loads by AJAX; typing "pro" sends 1 request; filter combined; modal validation errors; add with image (name with HTML is shown as text); delete with confirm and fade-out; network failure and 500 show messages with Retry; spinner hides after errors; mobile layout; with JavaScript off the server-rendered list and pagination still work.

## Demo video
Video: TODO
