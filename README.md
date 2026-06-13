# BookHaven — Online Book Store (Laravel)

A small but complete online book store built with Laravel, Blade and MySQL.
Visitors can browse, search and view books; an admin can manage the catalogue
from a protected dashboard. The home page also pulls live recommendations from
the public **Open Library API**.

## Features

- **Public store** — responsive home page, book listing with search +
  category filter + pagination, and a book details page.
- **Admin panel** — session-based admin login, dashboard with stats, and full
  CRUD for books (add / edit / delete, manage price, stock and availability).
- **API integration** — a "Discover" section on the home page fetches book
  metadata live from the Open Library API (cached 30 min, fails gracefully).
- **Clean MVC** — controllers, Eloquent models with relationships & query
  scopes, a dedicated service class for the API, middleware for admin access,
  and DRY Blade views (shared layout + reusable partials).

## Tech stack

- Laravel 8 (PHP 7.4+)
- MySQL (relational schema: `categories` 1—* `books`, plus `users`)
- Blade templates + Bootstrap 5 (via CDN, no UI kit/theme)

## Database schema

| Table        | Key columns                                                                 |
|--------------|------------------------------------------------------------------------------|
| `categories` | `id`, `name`, `slug`                                                         |
| `books`      | `id`, `category_id` (FK), `title`, `author`, `isbn`, `description`, `price`, `stock`, `is_available`, `cover_image` |
| `users`      | default Laravel users + `is_admin` flag                                     |

## Getting started

```bash
# 1. Install dependencies
composer install

# 2. Configure environment
cp .env.example .env
php artisan key:generate
# set DB_DATABASE / DB_USERNAME / DB_PASSWORD in .env

# 3. Create the database, run migrations and seed demo data
php artisan migrate:fresh --seed

# 4. Serve
php artisan serve
```

Visit `http://127.0.0.1:8000`.

### Admin credentials (seeded)

```
URL:      /admin/login
Email:    admin@bookstore.test
Password: password
```

## Project structure (key files)

```
app/
  Http/Controllers/
    HomeController.php              # home page + Open Library section
    BookController.php              # public listing + details
    Admin/AuthController.php        # admin login / logout
    Admin/DashboardController.php   # admin dashboard stats
    Admin/BookController.php        # admin book CRUD
  Http/Middleware/EnsureUserIsAdmin.php
  Models/{Book,Category,User}.php
  Services/OpenLibraryService.php   # API integration
database/
  migrations/                      # categories, books, users.is_admin
  seeders/                         # admin user, categories, books
resources/views/
  layouts/{app,admin}.blade.php
  partials/book-card.blade.php
  home.blade.php
  books/{index,show}.blade.php
  admin/login.blade.php
  admin/dashboard.blade.php
  admin/books/{index,create,edit,_form}.blade.php
routes/web.php
```
