# Canteen Food Ordering

A Laravel 12 canteen storefront with Laravel Breeze authentication and a database-backed cart for each customer.

## Setup

1. Install PHP and Composer dependencies with `composer install`.
2. Copy `.env.example` to `.env`, set your database connection, then run `php artisan key:generate`.
3. Run `php artisan migrate --seed` to create the tables and sample menu.
4. Run `npm install` and `npm run build`.
5. Start the app with `php artisan serve`.

Customers can register and log in using the Breeze screens. New accounts are always created with `user_type = 0`; `user_type = 1` is reserved for administrators and cannot be selected during public registration. To promote an existing account, use `php artisan tinker` and set that user's `user_type` to `1`.

Cart items are stored in `cart_items` and belong to both a user and a menu item. Guests can browse the menu but must sign in before adding items. Cart contents remain in the database when a user logs out.
