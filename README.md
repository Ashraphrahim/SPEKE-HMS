# SPEKE Hotel Management System

Laravel 12 / PHP 8.3 / MySQL starter application for a single hotel.

## Deploy to Railway
1. Upload the complete contents of this folder to the root of the GitHub repository (the files `composer.json`, `artisan`, `Dockerfile`, `railway.json`, `bootstrap/`, `app/`, `routes/`, `resources/`, `database/`, and `config/` must be at repository root).
2. In Railway, add a MySQL database service.
3. Create a service from this GitHub repository and select the `main` branch.
4. Add these variables to the app service: `APP_KEY` (generate with `php artisan key:generate --show` locally), `APP_URL` (the Railway domain), `DB_CONNECTION=mysql`, `DB_HOST=${{MySQL.MYSQLHOST}}`, `DB_PORT=${{MySQL.MYSQLPORT}}`, `DB_DATABASE=${{MySQL.MYSQLDATABASE}}`, `DB_USERNAME=${{MySQL.MYSQLUSER}}`, `DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}`, `SESSION_DRIVER=file`, `CACHE_STORE=file`, `ADMIN_EMAIL`, and a strong `ADMIN_PASSWORD`. Replace `MySQL` in references with your exact database service name if different.
5. Deploy. Container startup runs migrations and seeds the admin account.

## First login
Use the email/password configured by `ADMIN_EMAIL` and `ADMIN_PASSWORD`. Change the default password before public use.

## Included modules
Dashboard, rooms, guests, reservations, payments, staff, restaurant orders, inventory. Values are displayed in UGX where entered.
This is an initial working foundation; it is not yet a full production PMS. Features such as roommate/bed assignment, availability conflict prevention, invoices, audit logs, granular permissions, reports, backups and payment integrations require further implementation and testing before operational use.
