# Database updates for cPanel (no terminal)

The production server has no terminal, so `php artisan migrate` cannot run there. Every migration added after the first deployment gets a matching SQL file here, named by date, which does the same change and records the migration in the `migrations` table.

When deploying a new version:

1. Upload and extract the new zip (keep the server's `.env` and `storage` folder).
2. In phpMyAdmin, run the SQL files dated after your last update, oldest first (tab **SQL**, paste, **Go**). Each file runs once.

| File | Change |
|---|---|
| `2026-12-01-fuel-level.sql` | Fuel level at check-in on work orders (`work_orders.fuel_level`) |
