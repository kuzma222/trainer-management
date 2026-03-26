## Trainer Management System

Small CRUD + RBAC app built with Laravel and Tailwind (Blade UI) to manage:
- Trainers (CRUD)
- Roles and Permissions (CRUD + many-to-many assignment)
- Time Logs per trainer (CRUD + total hours worked)
- Dashboard summary (total trainers + hours)

### Quick start (SQLite)

1. Ensure `.env` uses SQLite:
   - `DB_CONNECTION=sqlite`
   - `DB_DATABASE=database/database.sqlite`

2. Rebuild schema and seed dummy data:
```bash
php artisan migrate:fresh --seed --force
```

3. Start the server:
```bash
php artisan serve
```

### Seed users (login / password)

Password for all seeded users is `password`:
- `admin@example.com` / `password` (full access)
- `manager@example.com` / `password`
- `trainer@example.com` / `password`

