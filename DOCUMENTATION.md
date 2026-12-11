# Spendly Expense Tracker: Full Documentation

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


---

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

---

# Architecture

## Folder layout
```
expense-tracker/
├── backend-src/                 Laravel application code (copied into ./backend by setup.sh)
│   ├── app/Models/              User, Category, Transaction, Budget
│   ├── app/Http/Controllers/    Auth, Category, Transaction, Budget, Dashboard
│   ├── database/migrations/     categories, transactions, budgets
│   ├── database/seeders/        DemoSeeder (demo account + sample data)
│   └── routes/api.php           all API routes
├── frontend/
│   └── src/
│       ├── api/http.js          Axios instance, token + 401 interceptors
│       ├── stores/              Pinia: auth, categories, transactions, budgets, dashboard
│       ├── router/index.js      routes + auth guard, lazy-loaded views
│       ├── views/               Landing, Login, Register, Dashboard, Transactions, Categories, Budgets
│       ├── components/          AppLayout, Modal, StatCard
│       ├── data/portfolio.js    text content of the landing page
│       └── utils/format.js      money / date helpers
├── docs/
├── setup.sh / setup.bat
└── README.md
```

## Request flow
```
Vue view → Pinia store action → Axios (adds Bearer token) → Laravel route
        → auth:sanctum middleware → controller (validates, scopes to user) → Eloquent → MySQL
        → JSON → store state → reactive view update
```

## Database schema
```
users            (id, name, email*, password, timestamps)               ← Laravel default
categories       (id, user_id→users, name, type[income|expense], color, UNIQUE(user_id,type,name))
transactions     (id, user_id→users, category_id→categories NULL ON DELETE SET NULL,
                  type, amount DECIMAL(12,2), description, date,
                  INDEX(user_id,date), INDEX(user_id,type,date))
budgets          (id, user_id→users, category_id→categories, month CHAR(7) 'YYYY-MM',
                  amount DECIMAL(12,2), UNIQUE(user_id,category_id,month))
personal_access_tokens                                                   ← Sanctum
```

## Key design decisions
- **Money as `DECIMAL(12,2)`**, never float, so sums are exact.
- **Per-user isolation:** every query starts from `$request->user()->relation()`, and foreign keys are validated with `Rule::exists(...)->where('user_id', ...)`, so one user can never read or attach another user's data.
- **Deleting a category keeps its transactions** (`SET NULL`); deleting a user cascades everything.
- **One budget per category per month:** `updateOrCreate` makes saving idempotent.
- **Shared filter query** in `TransactionController::filtered()` powers both the list and CSV export.
- **Trend data is grouped in PHP**, not with `DATE_FORMAT`, so it is database-agnostic and easy to test.
- **Token auth (Sanctum personal access tokens)** keeps the SPA and API deployable on separate domains. The token is stored in `localStorage`; see the security notes below.
- **Lazy-loaded routes** keep the landing page light (Chart.js only loads with the dashboard).

## Security notes
- Passwords hashed (`hashed` cast). Login/register throttled to 10 requests per minute.
- All input validated server-side; search input is escaped for `LIKE` wildcards.
- `localStorage` tokens are readable by any XSS. Vue escapes output by default and no `v-html` is used. For higher security switch to Sanctum cookie (SPA) auth on a shared parent domain.
- Set `APP_DEBUG=false` in production and restrict CORS origins (see DEPLOYMENT.md).

---

# API reference

Base URL: `http://127.0.0.1:8000/api`. Send `Accept: application/json`.
Protected routes need `Authorization: Bearer <token>`.
Validation errors return **422** `{ "message": "...", "errors": { "field": ["..."] } }`.

## Auth
| Method | Path | Body | Returns |
|---|---|---|---|
| POST | `/register` | `name, email, password, password_confirmation` | `201 { user, token }` (default categories are created) |
| POST | `/login` | `email, password` | `{ user, token }` |
| GET | `/me` | | current user |
| POST | `/logout` | | revokes the current token |

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"email":"demo@example.com","password":"password"}'
```

## Transactions
| Method | Path | Notes |
|---|---|---|
| GET | `/transactions` | Query: `search, type, category_id, from, to (YYYY-MM-DD), page, per_page (max 100)`. Laravel paginator response. |
| POST | `/transactions` | `type, category_id?, amount (>0), description?, date (YYYY-MM-DD)` → 201 |
| GET | `/transactions/{id}` | one transaction |
| PUT | `/transactions/{id}` | same body as POST |
| DELETE | `/transactions/{id}` | 204 |
| GET | `/transactions/export` | CSV file; accepts the same filters as the list |

Example item:
```json
{ "id": 12, "type": "expense", "amount": "42.50", "description": "Groceries",
  "date": "2026-12-03", "category_id": 4,
  "category": { "id": 4, "name": "Food & Dining", "color": "#f97316", "type": "expense" } }
```

## Categories
| Method | Path | Body |
|---|---|---|
| GET | `/categories?type=expense` | list (optional type filter) |
| POST | `/categories` | `name, type, color (#RRGGBB)` |
| PUT | `/categories/{id}` | same |
| DELETE | `/categories/{id}` | transactions become uncategorized; budgets are removed |

## Budgets
| Method | Path | Notes |
|---|---|---|
| GET | `/budgets?month=YYYY-MM` | each item has `amount`, `spent`, `percent` |
| POST | `/budgets` | `category_id (expense), month, amount`; updates if one exists |
| DELETE | `/budgets/{id}` | 204 |

## Dashboard
`GET /dashboard?month=YYYY-MM` returns:
```json
{ "month": "2026-12", "income": 3640, "expense": 2115, "balance": 1525, "savings_rate": 41.9,
  "by_category": [{ "name": "Rent & Utilities", "color": "#8b5cf6", "total": 1010 }],
  "trend": [{ "month": "2026-07", "label": "Jul 2026", "income": 3500, "expense": 1900 }],
  "budgets": [{ "id": 1, "category": { "name": "Food & Dining" }, "amount": 400, "spent": 288, "percent": 72 }],
  "recent": [ /* last 6 transactions */ ] }
```

## Status codes
`200/201/204` success · `401` missing or invalid token · `404` not found **or not yours** · `422` validation · `429` throttled.

---

# Deployment

## 1. Build the frontend
```bash
cd frontend
cp .env.example .env      # set VITE_API_URL=https://api.yourdomain.com/api and your name / links
npm ci && npm run build   # output in frontend/dist
```
Upload `dist/` to any static host (Netlify, Vercel, Cloudflare Pages, Nginx).
Because the app uses HTML5 history routing, configure a fallback so every path serves `index.html`
(Netlify: `/* /index.html 200` in `dist/_redirects`; Nginx: `try_files $uri /index.html;`).

## 2. Deploy the API
Any PHP 8.2+ host (VPS, Laravel Forge, shared hosting with SSH).
```bash
cd backend
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate
# edit .env: APP_ENV=production, APP_DEBUG=false, APP_URL=https://api.yourdomain.com, DB_*
php artisan migrate --force
php artisan db:seed --class=DemoSeeder --force    # optional: keeps the live demo account
php artisan config:cache && php artisan route:cache
```
Point the web server's document root at `backend/public`.

## 3. CORS (frontend and API on different domains)
Run `php artisan config:publish cors`, then in `config/cors.php` set
`'allowed_origins' => ['https://yourdomain.com']`.

## 4. Production checklist
- [ ] HTTPS everywhere
- [ ] `APP_DEBUG=false`, strong `DB_PASSWORD`
- [ ] CORS limited to your frontend origin
- [ ] Optional: scheduled `php artisan db:seed --class=DemoSeeder --force` to reset the public demo account daily

---

# Make the portfolio yours
1. `frontend/.env`: `VITE_OWNER_NAME`, `VITE_OWNER_ROLE`, `VITE_GITHUB_URL`, `VITE_EMAIL`, `VITE_CURRENCY` (e.g. `NPR`, `USD`, `EUR`).
2. `frontend/src/data/portfolio.js`: feature cards, tech stack chips, API table, engineering highlights.
3. `frontend/src/views/LandingView.vue`: layout and the hero text. Add real screenshots by placing images in `frontend/public/` and using `<img src="/shot.png">`.
4. Brand name "Spendly": search and replace in `index.html`, `LandingView.vue`, `AppLayout.vue`, auth views.
5. Colours: the UI uses Tailwind's `indigo` as the accent; replace `indigo-` with another palette name project-wide.
