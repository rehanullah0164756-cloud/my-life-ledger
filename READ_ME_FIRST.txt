# ✅ Migration Fix — Instructions

## What to do:

### Step 1 — Delete ALL files inside your migrations folder
Go to: `database/migrations/`
Delete every single .php file inside it.

### Step 2 — Copy ALL files from this zip into your migrations folder
Copy all 8 files from this zip into:
`database/migrations/`

Your migrations folder should now contain exactly these files:
```
0001_01_01_000000_create_users_table.php        ← users + sessions + password_resets
0001_01_01_000001_create_cache_table.php        ← cache
0001_01_01_000002_create_jobs_table.php         ← jobs + batches + failed_jobs
2024_01_01_000002_create_contacts_table.php     ← contacts
2024_01_01_000003_create_entries_table.php      ← entries (core)
2024_01_01_000004_create_financial_records_table.php
2024_01_01_000005_create_attachments_table.php
```

### Step 3 — Run this command:
```bash
php artisan migrate:fresh --seed
```

### Step 4 — Start server:
```bash
php artisan serve
```

### Step 5 — Open browser:
http://localhost:8000

Demo login:
- Email: demo@lifeledger.com
- Password: password
