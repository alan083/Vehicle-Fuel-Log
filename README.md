# Vehicle Fuel Log — Admin Edition

A Laravel 12 + Blade application (Navy Blue, White & Crimson Red theme) for managing fleet vehicles, fuel logs, mileage efficiency, obsolete entry cleanup, and single-admin authentication.

## Default Admin Login

- **Login URL:** `/login`
- **Admin ID:** `Alan@marwadi` (or Email: `alan@fuellog.local`)
- **Password:** `Alan@7331`

You can change your Admin ID, Email, Display Name, and Password inside the **Admin Panel → ID & Password** (`/admin/settings`).

## Running Locally

```bash
cd "C:\Users\Alan Thomas\Desktop\My Projects\Vehicle-Fuel-Log"
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

## Running Tests

```bash
php artisan test
```
