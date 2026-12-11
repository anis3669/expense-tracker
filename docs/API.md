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
