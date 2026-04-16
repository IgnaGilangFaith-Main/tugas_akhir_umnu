# Project Guidelines

## Build and Test

- Install dependencies with `composer install` and `npm install`.
- Run the app with `php artisan serve` and `npm run dev`.
- Run tests with `php artisan test` (or `vendor/bin/phpunit`).
- Build production assets with `npm run build`.

## Architecture

- This is a Laravel 12 Blade app with domain-driven route files in `routes/`, wired from `routes/web.php`.
- Business domains are split by module: kursus, sertifikat, keuangan, SDM, and user management.
- Course modules follow a repeatable pattern across route, controller, form request, model, and views.

## Conventions

- Use Indonesian naming for fields, validation messages, labels, and domain concepts.
- Route files use snake_case names (for example `routes/bahasa_inggris.php`) and most URLs use the existing mixed style (`/data_bahasa_inggris`, `/tambah-bahasa_inggris`, etc.). Follow the module you are editing; do not normalize unrelated routes.
- Enrollment models use `SoftDeletes`, explicit table names, and date casts.
- Course modules commonly use a dual-model structure: enrollment model plus certificate model (`BahasaInggris` + `SertifikatBahasaInggris`, etc.).
- `paket` is stored as JSON text in records and transformed in controllers for form input and display.

## Auth and Permissions

- Protected routes typically use `auth`, `verified`, and `blocked` middleware.
- `User` uses Spatie `HasRoles`; role/permission setup is seeded from `database/seeders/RolePermissionSeeder.php`.
- Blocked users are handled by `app/Http/Middleware/IsBlockedUser.php` via `blocked_at`.

## Pitfalls

- Permission migration/cache setup is the main environment gotcha. Read `tutorial.md` before changing permission migrations or cache store behavior.
- In production-like setups using database cache, create the cache table before permission-related migrations (`php artisan cache:table`).
- Keep soft-delete behavior intact (restore and force-delete flows exist in module routes/controllers).

## Key References

- Route composition: `routes/web.php`
- Route template pattern: `routes/bahasa_inggris.php`
- Controller pattern (CRUD + filter + export + restore): `app/Http/Controllers/BahasaInggrisController.php`
- Enrollment model pattern: `app/Models/BahasaInggris.php`
- Request validation pattern: `app/Http/Requests/TambahBahasaInggrisRequest.php`
- Permission config: `config/permission.php`
- Seeder examples: `database/seeders/RolePermissionSeeder.php`, `database/seeders/SuperUserSeeder.php`
- Migration troubleshooting: `tutorial.md`
