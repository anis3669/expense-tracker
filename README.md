# 💸 Spendly: Expense Tracker (Vue 3 + Laravel + MySQL)

A full-stack expense tracker and portfolio showcase site.

| Layer | Tech |
|---|---|
| Frontend | Vue 3 (Composition API), Pinia, Vue Router, Tailwind CSS v4, Vite, Axios, Chart.js |
| Backend | Laravel (REST JSON API), Laravel Sanctum (token auth), Eloquent |
| Database | MySQL |

**Features:** portfolio landing page · register / login · dashboard (totals, 6-month chart, category doughnut) ·
transactions CRUD with search, filters, pagination · custom categories · monthly budgets with progress bars · CSV export · demo account.

## Quick start

```bash
# 1. one-time: creates ./backend (Laravel) and copies the app code into it
./setup.sh            # Windows: setup.bat

# 2. create a MySQL database called expense_tracker, then edit backend/.env
#    DB_CONNECTION=mysql  DB_DATABASE=expense_tracker  DB_USERNAME=root  DB_PASSWORD=...

# 3. API
cd backend
php artisan migrate:fresh --seed     # also creates demo@example.com / password
php artisan serve                    # http://127.0.0.1:8000

# 4. Frontend (new terminal)
cd frontend
npm install
npm run dev                          # http://localhost:5173
```

Open http://localhost:5173 and click **Try the live demo**.

## Documentation

- [docs/SETUP.md](docs/SETUP.md): requirements, step-by-step install, troubleshooting
- [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md): folder layout, database schema, design decisions
- [docs/API.md](docs/API.md): every endpoint with request / response examples
- [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md): production build and hosting
- [docs/CUSTOMIZE.md](docs/CUSTOMIZE.md): make the portfolio page yours

Everything is also merged into one file: [DOCUMENTATION.md](DOCUMENTATION.md).
