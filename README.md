# BrewBliss POS

Desktop-first, offline-ready coffee shop POS built with Laravel + MySQL for local WAMP deployment.

## Features

- Login/logout with role-based access (`admin`, `cashier`) and active-user-only login.
- Product and category management.
- POS checkout with stock validation and stock deduction.
- Order history, order detail, and receipt reprint.
- 58mm thermal receipt print layout via browser print dialog.
- Stock adjustments and stock movement history.
- Basic reports (sales totals, payment summary, top products, low stock).
- Shop settings (name, phone, address, currency, tax, footer, logo, auto-print flag).
- User management for cashier/admin accounts.

## Demo Credentials

- Admin: `admin@coffeepos.test` / `password`
- Cashier: `cashier@coffeepos.test` / `password`

## Local Setup (WAMP)

1. Place project in `C:/wamp64/www/BrewBliss` (or preferred local folder).
2. Install PHP dependencies:
   - `composer install`
3. Create `.env` (if needed) and set:
   - `APP_NAME="BrewBliss"`
   - `APP_URL=http://127.0.0.1:8000` or your WAMP local URL
   - `DB_CONNECTION=mysql`
   - `DB_HOST=127.0.0.1`
   - `DB_PORT=3306`
   - `DB_DATABASE=brewbliss`
   - `DB_USERNAME=root`
   - `DB_PASSWORD=`
4. Create MySQL database `brewbliss` in phpMyAdmin.
5. Generate app key:
   - `php artisan key:generate`
6. Run migrations and seed demo data:
   - `php artisan migrate --seed`
7. Create storage symlink:
   - `php artisan storage:link`

## Run Locally

Option A: Artisan server
- `php artisan serve`
- Open `http://127.0.0.1:8000`

Option B: WAMP local URL / virtual host
- Configure Apache virtual host pointing to `public/`
- Use matching `APP_URL` in `.env`

## Receipt Printing

- Open an order and choose **Print Receipt**.
- Browser print dialog opens automatically.
- Layout is optimized for 58mm thermal printers.
