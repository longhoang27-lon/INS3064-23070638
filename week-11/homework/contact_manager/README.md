# Contact Manager — OOP + MVC (Homework 11)

## Setup
1. Start Apache and MySQL in XAMPP.
2. Import `setup.sql` in phpMyAdmin (creates the `contact_manager` database with 6 contacts).
3. Check the connection settings in `config/database.php` (default: `root`, empty password).
4. Open http://localhost/INS306404/week-11/homework/contact_manager/public/

## Architecture
```
Browser ──► public/index.php (front controller: session, autoloader)
                 │
                 ▼
            app/core/Router.php ── ?route=... ──► ContactController action
                                                    │            │
                                                    ▼            ▼
                                        app/models/ContactModel   app/views/...
                                                    │
                                                    ▼
                                    app/core/Database.php (Singleton PDO)
```
- **Model** (`app/models/`): `Model` is an abstract base class that gets the shared PDO connection. `ContactModel` holds every SQL query and the validation rules.
- **View** (`app/views/`): HTML only. `layout.php` wraps every page; `contacts/` has index, create, edit, delete and not_found.
- **Controller** (`app/controllers/ContactController.php`): reads the request, calls the model, chooses a view or redirects.
- **Router** (`app/core/Router.php`): maps a route name to a controller method with `match`; unknown routes get a 404 page.
- **Database** (`app/core/Database.php`): Singleton, so the whole request uses one PDO connection.
- **Autoloading**: `spl_autoload_register` turns `App\Models\ContactModel` into `app/models/ContactModel.php`, so no class file is required by hand.

## Routes
| Route | Method | Action |
|---|---|---|
| `index.php` (`/`) | GET | List, search, sort |
| `?route=create` | GET | Add form |
| `?route=store` | POST | Validate and insert |
| `?route=edit&id=N` | GET | Edit form |
| `?route=update` | POST | Validate and update |
| `?route=delete&id=N` | GET / POST | Confirmation page / real delete |
