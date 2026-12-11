# Setup guide

## Requirements
- PHP 8.2+ with extensions `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`
- Composer 2
- Node.js 20+ and npm
- MySQL 8 (or MariaDB 10.6+)

## Why `setup.sh`?
This repo ships only the **application code** (`backend-src/`), not the whole Laravel framework (`vendor/` is hundreds of MB).
`setup.sh` / `setup.bat` runs `composer create-project laravel/laravel backend`, installs Sanctum with `php artisan install:api`,
and copies `backend-src/` over the fresh project. It is safe to re-run: it will not recreate `backend/` if it exists, it only re-copies your code.

If you prefer to do it by hand:

```bash
composer create-project laravel/laravel backend
cd backend && php artisan install:api --no-interaction
cd ..
cp -r backend-src/. backend/          # Windows: xcopy /E /Y backend-src backend
```

## Database
1. Create the database:
   ```sql
   CREATE DATABASE expense_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. In `backend/.env` set:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=expense_tracker
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```
   (`backend-src/.env.mysql.example` is a ready-made template.)
3. Migrate and seed:
   ```bash
   cd backend
   php artisan migrate:fresh --seed
   ```
   The seeder creates **demo@example.com / password** with ~6 months of sample transactions and budgets.

## Run
```bash
# terminal 1
cd backend && php artisan serve          # API on :8000

# terminal 2
cd frontend && cp .env.example .env && npm install && npm run dev   # app on :5173
```
In development Vite proxies `/api` to `127.0.0.1:8000`, so no CORS setup is needed.

## Troubleshooting
| Problem | Fix |
|---|---|
| `could not find driver` | Enable `pdo_mysql` in `php.ini` |
| `SQLSTATE[HY000] [1049] Unknown database` | Create the database (see above) |
| Frontend shows network errors | Make sure `php artisan serve` is running on port 8000 |
| `Class "Laravel\Sanctum\HasApiTokens" not found` | Run `php artisan install:api` inside `backend/` |
| 401 after login | Clear `localStorage` (DevTools > Application) and sign in again |
| Port 8000 busy | `php artisan serve --port=8001` and change the proxy target in `frontend/vite.config.js` |
