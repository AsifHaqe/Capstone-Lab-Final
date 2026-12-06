# Member 2 implementation: F3 and F4

This project is Laravel 12. Member 2's implementation adds:

- `menu_items` database migration and `MenuItem` model
- Admin menu CRUD (create, read, update, delete)
- Availability toggle
- Customer menu with name search, category filter and min/max price filters
- A separate sample-data seeder

## Files added

- `app/Models/MenuItem.php`
- `app/Http/Controllers/MenuItemController.php`
- `app/Http/Middleware/EnsureStubAdmin.php`
- `database/migrations/2026_12_06_000000_create_menu_items_table.php`
- `database/seeders/MenuItemSeeder.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/menu/index.blade.php`
- `resources/views/menu/admin/*`
- `MEMBER2_SETUP.md`

Modified:
- `routes/web.php`
- `bootstrap/app.php`

## Run the menu database migration

From the `food-app` directory:

```bash
php artisan migrate
```

Seed sample menu items:

```bash
php artisan db:seed --class=MenuItemSeeder
```

The seeder uses `updateOrCreate`, so running it more than once will not duplicate the six sample items.

## Routes

- Customer menu: `GET /menu`
- Admin menu list: `GET /admin/menu`
- Add item form: `GET /admin/menu/create`
- Save item: `POST /admin/menu`
- Edit item: `GET /admin/menu/{menuItem}/edit`
- Update item: `PUT /admin/menu/{menuItem}`
- Delete item: `DELETE /admin/menu/{menuItem}`
- Toggle availability: `PATCH /admin/menu/{menuItem}/availability`

## Temporary admin stub contract

Admin routes use middleware alias `stub.admin`. Until real authentication is merged, it expects the shared Laravel session to contain:

```php
session([
    'current_user' => [
        'id' => 1,
        'role' => 'admin',
    ],
]);
```

Customer browsing does not require login. The admin middleware deliberately denies access if there is no `current_user` array with `role` equal to `admin`.

**Team integration:** agree with Member 1 on this exact session shape. If their stub login uses a different shape (for example a user ID in a header), update `EnsureStubAdmin.php` in one place. When real authentication and role middleware are merged, replace this temporary middleware rather than keeping two competing authentication systems.

## Important merge note

This implementation intentionally adds only the `menu_items` migration. It does not modify Member 1's users/authentication migration or create carts/orders tables. The whole team should coordinate migration naming and the final shared schema before merging.

## Validation rules

- Name: required, max 120 characters
- Category: required, max 80 characters
- Price: numeric and strictly greater than 0
- Availability: boolean toggle

Customer menu queries only return records where `available = true`; the admin list shows both available and unavailable records.
