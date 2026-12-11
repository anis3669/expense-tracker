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
