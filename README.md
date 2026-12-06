# Nook & Kiln

A small online shop for handmade ceramics, built with Laravel 11.

Features: product catalogue with search, category filter, sorting and pagination;
product pages; session-based cart; checkout that saves orders and reduces stock;
order confirmation page.

## Requirements

- PHP 8.2 or newer (with the `sqlite3`, `mbstring`, `openssl`, `xml`, `ctype`, `fileinfo` extensions)
- Composer

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Then open http://localhost:8000

The database is a SQLite file at `database/database.sqlite` (already created, empty).

## Where things are

- `app/Http/Controllers/` – shop, cart and checkout controllers
- `app/Support/Cart.php` – the session cart
- `database/seeders/DatabaseSeeder.php` – sample products (edit this to change the catalogue)
- `resources/views/` – Blade templates
- `public/css/style.css` – all styling

To reset the sample data: `php artisan migrate:fresh --seed`
