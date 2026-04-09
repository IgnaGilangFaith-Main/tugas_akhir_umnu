# Copilot Instructions: Elmuna Training Management System

## Project Overview

**Elmuna** (El Muna) is a Laravel 12-based institutional training and course management system that handles:

- **Course Management** (8 types): English, Graphic Design, Digital Marketing, Computer, Driving, Programming, Public Speaking, Video/Photo
- **Participant Enrollment**: Registration, progress tracking, and course completion
- **Certificate Management**: Automatic certificate generation upon course completion
- **HR Operations**: Employee Records (Karyawan), Attendance (Presensi), Entry/Exit Logging (Masuk/Keluar)
- **Financial Tracking**: Income (Pemasukan), Expenses (Pengeluaran), Receipts (Kuitansi)
- **Role-Based Access Control**: Admin, Staff, Instructors, Participants via Spatie Permission

**Key Tech Stack:**

- Laravel 12, PHP 8.2+
- Spatie Permission 6.22 (RBAC)
- PHPSpreadsheet 2.2 (Excel Export)
- SimpleQRCode (Certificate QR codes)
- SweetAlert/PHP-Flasher (Notifications)
- Blade/Vite for frontend

---

## Architecture & Conventions

### Route Organization (Domain-Driven)

Routes are organized by business domain in `routes/` and required in `routes/web.php`:

```
routes/
├── web.php                           # Main entry point (imports all domain routes)
├── bahasa_inggris.php               # English course routes (template pattern)
├── desain_grafis.php
├── digital_marketing.php
├── sertifikat_bahasa_inggris.php    # Certificate routes
├── karyawan.php                      # HR: Employees
├── presensi.php                      # HR: Attendance
├── kuitansi.php                      # Finance: Receipts
├── pemasukan.php                     # Finance: Income
├── pengeluaran.php                   # Finance: Expenses
└── ...                               # [Other domains]
```

**Route Pattern** (from bahasa_inggris.php template):

```php
Route::middleware(['auth'])->group(function () {
    Route::get('/bahasa-inggris', [BahasaInggrisController::class, 'index'])->name('bahasa_inggris.index');
    Route::post('/bahasa-inggris/filter', [BahasaInggrisController::class, 'filter'])->name('bahasa_inggris.filter');
    Route::get('/bahasa-inggris/export', [BahasaInggrisController::class, 'export'])->name('bahasa_inggris.export');
    Route::get('/bahasa-inggris/create', [BahasaInggrisController::class, 'create'])->name('bahasa_inggris.create');
    Route::post('/bahasa-inggris', [BahasaInggrisController::class, 'store'])->name('bahasa_inggris.store');
    // ... standard CRUD + restore/forceDelete for soft deletes
});
```

### Model Patterns

**Dual-Model for Courses** (Enrollment + Certificate):

- `BahasaInggris` - course enrollment/registration data
- `SertifikatBahasaInggris` - certificate with grades/subjects

**Key Traits & Features:**

- `SoftDeletes` - all enrollment models soft-delete instead of destroy
- `Casts` - date formatting (created_at, updated_at) and JSON fields (paket as array)
- `Table` name override: e.g., `protected $table = 'daftar_bahasa_inggris';`
- Mass-assignable: `protected $fillable` for all user-input fields

**Example Model** (BahasaInggris.php):

```php
class BahasaInggris extends Model
{
    use SoftDeletes;

    protected $table = 'daftar_bahasa_inggris';
    protected $fillable = ['nik', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'paket', ...];
    protected $casts = ['created_at' => 'datetime', 'paket' => 'array'];
}
```

### Controller Patterns

**Standard CRUD Controller** (BahasaInggrisController template):

Methods:

- `index()` - list with pagination, filtering, soft-delete display toggle
- `create()` - show form
- `store()` - save with date formatting and JSON paket processing
- `show()`, `edit()`, `update()`, `destroy()` - standard CRUD
- `filter()` - POST-based filtering (search + date range)
- `export()` - Excel export via PHPSpreadsheet
- `restore()` - restore soft-deleted records
- `forceDelete()` - permanent delete

**Common Utilities** (used across controllers):

```php
// Date formatting (handles Y-m-d from form input)
protected function formatTanggal($date) {
    return Carbon::parse($date)->format('Y-m-d');
}

// Process paket (convert checkbox array to JSON)
protected function processPaket($request) {
    return array_filter($request->all(), fn($key) => strpos($key, 'paket_') === 0, ARRAY_FILTER_USE_KEY);
}
```

### Validation & Authorization (Form Requests)

Each domain has paired Form Request classes:

- `TambahBahasaInggrisRequest` (create validation)
- `EditBahasaInggrisRequest` (update validation)

Located in `app/Http/Requests/`

**Key Validations:**

- NIK: 16-character numeric string (Indonesian ID)
- Dates: valid date format
- Email: unique per course
- Paket: checkbox arrays stored as JSON

### Authentication & Authorization

**User Model:**

- Uses `HasRoles` trait from Spatie Permission
- `blocked_at` field for user status (not just banned)
- Custom middleware checks:
    - `IsBlockedUser` - reject if `blocked_at` is set
    - `IsEmailVerified` - verify email before operations
    - `IsLoggedIn` - standard auth check

**Permissions/Roles** (configured in `config/permission.php`):

- Roles: Admin, Staff, Instructor, Participant
- Permissions: Course-specific (e.g., `create_bahasa_inggris`, `edit_sertifikat_digital_marketing`)

### Naming Conventions

| Element         | Convention                   | Example                                         |
| --------------- | ---------------------------- | ----------------------------------------------- |
| **Models**      | PascalCase, singular         | `BahasaInggris`, `SertifikatKomputer`           |
| **Controllers** | PascalCase + "Controller"    | `BahasaInggrisController`                       |
| **Routes**      | kebab-case, domain-prefixed  | `/bahasa-inggris`, `/sertifikat-desain-grafis`  |
| **Tables**      | snake_case, prefixed by type | `daftar_bahasa_inggris`, `sertifikat_komputer`  |
| **Route Files** | snake_case, singular         | `bahasa_inggris.php`, `sertifikat_komputer.php` |
| **Language**    | **Indonesian throughout**    | Field names, validation messages, UI labels     |

---

## Common Development Tasks

### Adding a New Course Type

When adding a new course (e.g., "Video Editing"):

1. **Create Models**:

    ```bash
    php artisan make:model VideoEditing -m
    php artisan make:model SertifikatVideoEditing -m
    ```

    Use existing course models as templates; ensure `SoftDeletes`, table name override, fillable fields.

2. **Create Controller**:

    ```bash
    php artisan make:controller VideoEditingController
    ```

    Copy `BahasaInggrisController` as template; adjust model references.

3. **Create Form Requests**:

    ```bash
    php artisan make:request TambahVideoEditingRequest
    php artisan make:request EditVideoEditingRequest
    ```

4. **Create Routes File**:
   Create `routes/video_editing.php` following `routes/bahasa_inggris.php` pattern.
   Add require statement in `routes/web.php`:

    ```php
    require base_path('routes/video_editing.php');
    ```

5. **Create Migration Permissions** (if using RBAC):

    ```bash
    php artisan make:migration add_video_editing_permissions
    ```

6. **Create Views** (if needed):
   Follow existing Blade templates in `resources/views/`

### Setting Up Development Environment

1. **Clone & Install**:

    ```bash
    cd /home/gilang/Documents/Laravel/tugas_akhir
    composer install
    npm install
    cp .env.example .env
    php artisan key:generate
    ```

2. **Database Setup**:

    ```bash
    php artisan migrate
    php artisan db:seed --class=SuperUserSeeder  # Or specific seeder
    ```

3. **Development Server**:

    ```bash
    php artisan serve         # Laravel server (localhost:8000)
    npm run dev               # Vite asset compilation
    ```

4. **Cache/Config**:
    ```bash
    php artisan config:cache
    php artisan route:cache
    ```

### Running Tests

**Unit Tests**:

```bash
php artisan test tests/Unit
```

**Feature Tests**:

```bash
php artisan test tests/Feature
```

**All Tests** (PHPUnit):

```bash
php artisan test
# or directly:
vendor/bin/phpunit
```

**Configuration**: Test database uses SQLite in-memory (`:memory:`) per phpunit.xml.

### Exporting Data

Controllers implement `export()` method using PHPSpreadsheet:

```bash
# Trigger via route: /bahasa-inggris/export
# Downloads Excel file with all records + filtering
```

### Managing Soft Deletes

**Display Soft-Deleted Records**:

```blade
@if($show_soft_deleted)
    @includeIf('bahasa_inggris.soft_deleted_list')
@endif
```

**Restore**:

```php
Route::patch('/bahasa-inggris/{id}/restore', [BahasaInggrisController::class, 'restore']);
```

**Permanent Delete**:

```php
Route::delete('/bahasa-inggris/{id}/force-delete', [BahasaInggrisController::class, 'forceDelete']);
```

---

## Key Files Reference

| File                                             | Purpose            | When to Edit                                     |
| ------------------------------------------------ | ------------------ | ------------------------------------------------ |
| [routes/web.php](routes/web.php)                 | Route entry point  | Adding/organizing domain route files             |
| [config/permission.php](config/permission.php)   | RBAC configuration | Spatie Permission settings (cache store, models) |
| [app/Models/User.php](app/Models/User.php)       | User with roles    | Adding auth traits/properties                    |
| [.env](../.env), [.env.example](../.env.example) | Environment config | Database, app name, mail, permission cache store |
| [phpunit.xml](phpunit.xml)                       | Test configuration | Test database, test suite paths                  |

---

## Troubleshooting

### Migration Issues

**Problem**: "Base table or view not found: cache" during migration

**Solution**: See [tutorial.md](../tutorial.md). Two options:

- Dev: Set `CACHE_STORE=array` in `config/permission.php`
- Prod: Run `php artisan cache:table` before migrate

### Permission Cache Issues

After modifying permissions/roles:

```bash
php artisan cache:forget spatie.permission.cache
# or test:
php artisan artisan tinker --execute="app('cache')->forget('spatie.permission.cache')"
```

### Database Seeding

```bash
php artisan migrate:fresh --seed  # Reset + reseed all
php artisan db:seed              # Run all seeders
php artisan db:seed --class=SuperUserSeeder --class=OtherSeeder  # Specific
```

---

## Important Notes for AI Agents

1. **Indonesian Naming**: All domain names, field names, and labels are in Indonesian. When adding features, maintain this convention.

2. **Soft Delete Pattern**: Always check if a model uses `SoftDeletes` before implementing delete functionality.

3. **Dual Models**: Courses have two models—enrollment (e.g., `BahasaInggris`) and certificate (e.g., `SertifikatBahasaInggris`). Keep them in sync.

4. **JSON Fields**: Some fields (e.g., `paket`) are stored as JSON arrays. Handle appropriately in forms and controllers.

5. **Middleware**: Custom middleware (`IsBlockedUser`, `IsEmailVerified`) wraps standard auth. Check controllers for specific middleware requirements.

6. **Excel Export**: PHPSpreadsheet is used; logic is in controller `export()` methods. Maintain consistent export structure.

7. **No API Yet**: This is a traditional Blade-based app. Sanctum is installed but not actively used for API routes (yet).

8. **Testing**: Use PHPUnit. Tests run against SQLite in-memory database; use factories and seeders for test data.

---

## Related Documentation

- [Laravel 12 Docs](https://laravel.com/docs/12)
- [Spatie Permission Docs](https://spatie.be/docs/laravel-permission)
- [PHPSpreadsheet Docs](https://phpspreadsheet.readthedocs.io/)
- [Tutorial: Spatie Permission Migration](../tutorial.md)
