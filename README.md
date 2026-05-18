# 📖 My Life Ledger — Laravel Application

> Record every moment of your life. Find any memory, years later.

---

## 🗂️ Project Structure

```
life-ledger/
├── .env                          ← Environment configuration
├── composer.json                 ← PHP dependencies
├── bootstrap/
│   ├── app.php                   ← Laravel 11 application bootstrap
│   └── providers.php             ← Service providers list
├── config/
│   ├── app.php                   ← App config + entry types + moods
│   ├── database.php              ← Database connections
│   ├── filesystems.php           ← Disk configuration
│   └── mail.php                  ← Mail configuration
├── database/
│   ├── migrations/
│   │   ├── ..._create_users_table.php
│   │   ├── ..._create_contacts_table.php
│   │   ├── ..._create_entries_table.php
│   │   ├── ..._create_financial_records_table.php
│   │   ├── ..._create_attachments_table.php
│   │   └── ..._create_support_tables.php
│   └── seeders/
│       └── DatabaseSeeder.php    ← Demo data seeder
├── app/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Entry.php             ← Core model with scopes
│   │   ├── Contact.php
│   │   ├── FinancialRecord.php
│   │   └── Attachment.php
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── EntryController.php   ← Full CRUD + search
│   │   ├── LoanController.php
│   │   ├── ContactController.php
│   │   └── ProfileController.php
│   ├── Http/Middleware/
│   │   ├── SetLocale.php
│   │   └── EnsureUserOwnsResource.php
│   ├── Policies/
│   │   └── EntryPolicy.php
│   └── Providers/
│       └── AppServiceProvider.php
├── routes/
│   ├── web.php                   ← All web routes
│   ├── api.php                   ← API routes (search, calendar)
│   ├── auth.php                  ← Authentication routes
│   └── console.php               ← Scheduled commands
└── resources/
    └── views/
        ├── layouts/app.blade.php ← Master layout with sidebar
        ├── welcome.blade.php     ← Landing page
        ├── dashboard/
        │   ├── index.blade.php
        │   └── on-this-day.blade.php
        ├── entries/
        │   ├── index.blade.php   ← Search + filter
        │   ├── create.blade.php  ← New entry form
        │   ├── edit.blade.php
        │   ├── show.blade.php
        │   └── _card.blade.php   ← Reusable card partial
        ├── loans/
        │   └── index.blade.php   ← Finances dashboard
        ├── contacts/
        │   ├── index.blade.php
        │   └── show.blade.php
        ├── profile/
        │   └── edit.blade.php
        └── auth/
            ├── login.blade.php
            └── register.blade.php
```

---

## ⚡ Installation (Step by Step)

### 1. Create a new Laravel project
```bash
composer create-project laravel/laravel life-ledger
cd life-ledger
```

### 2. Copy all provided files into the project
Replace/add all the files from this package into your project directory.

### 3. Install PHP dependencies
```bash
composer require barryvdh/laravel-dompdf maatwebsite/excel laravel/scout spatie/laravel-tags
composer require --dev laravel/breeze
```

### 4. Install Breeze (for auth scaffolding)
```bash
php artisan breeze:install blade
```

### 5. Configure your environment
Edit `.env` and update:
```dotenv
DB_DATABASE=life_ledger
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=your_app_password
```

### 6. Generate application key
```bash
php artisan key:generate
```

### 7. Create the database
```sql
CREATE DATABASE life_ledger CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 8. Run migrations and seed demo data
```bash
php artisan migrate
php artisan db:seed
```

### 9. Create storage link
```bash
php artisan storage:link
```

### 10. Start the development server
```bash
php artisan serve
```

Visit: **http://localhost:8000**

Demo login:
- **Email:** demo@lifeledger.com
- **Password:** password

---

## 🌐 Key URLs

| URL | Description |
|-----|-------------|
| `/` | Landing page |
| `/dashboard` | Main dashboard |
| `/entries` | All entries + search |
| `/entries/create` | New entry form |
| `/on-this-day` | Memories from this date |
| `/finances` | Loans & Sadaqah dashboard |
| `/contacts` | People book |
| `/profile` | Settings |
| `/api/entries/search?q=term` | AJAX search API |
| `/api/calendar/2024/3` | Calendar data API |

---

## ⚙️ Production Setup

### Queue Worker (for emails/notifications)
```bash
php artisan queue:work --daemon
```

### Task Scheduler (add to crontab)
```bash
* * * * * cd /path/to/life-ledger && php artisan schedule:run >> /dev/null 2>&1
```

### Cache optimization
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### File storage (S3 for production)
Update `.env`:
```dotenv
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=me-south-1
AWS_BUCKET=life-ledger-files
```

---

## 🧩 Extending the App

### Add new entry type
In `config/app.php` under `ledger.entry_types`:
```php
'gratitude' => ['label' => 'Gratitude', 'icon' => '🙏', 'color' => '#A78BFA'],
```

### Add new scheduled report
In `routes/console.php`:
```php
Schedule::call(function () {
    // your logic
})->weekly()->name('weekly-summary');
```

### Export to PDF
```php
// In a controller:
$pdf = Pdf::loadView('exports.entries-pdf', ['entries' => $entries]);
return $pdf->download('my-entries.pdf');
```

---

## 📦 Dependencies

| Package | Purpose |
|---------|---------|
| `laravel/breeze` | Auth scaffolding |
| `barryvdh/laravel-dompdf` | PDF export |
| `maatwebsite/excel` | Excel export |
| `laravel/scout` | Full-text search |
| Alpine.js (CDN) | UI interactivity |
| Tailwind CSS (CDN) | Styling |

---

## 🔐 Security Features

- ✅ All entries isolated per user (EntryPolicy)
- ✅ CSRF protection on all forms
- ✅ File downloads require ownership check
- ✅ Rate limiting on login
- ✅ Soft deletes (data recovery possible)
- ✅ Password hashing (bcrypt)
- ✅ Session-based auth with remember me

---

*Built with ❤️ using Laravel 11 · Private & secure · Your life, your data.*
