# Crumb & Co. Bakery

A small bakery ordering app for browsing pastries, pizza, burgers, and drinks. Add items to your order, adjust quantities, and see the total update immediately. Use **Save order snapshot** to download a PNG receipt with your items and total.

## Run locally

From the `food-app` directory:

1. Install PHP dependencies with `composer install`.
2. Copy `.env.example` to `.env`, then run `php artisan key:generate`.
3. Install frontend dependencies with `npm install`.
4. Start the app with `composer run dev`.

The app is available at `http://localhost:8000`.

## Build and test

- `npm run build` builds the frontend assets.
- `php artisan test` runs the Laravel tests.
