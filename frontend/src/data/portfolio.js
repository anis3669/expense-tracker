// Edit this file to personalise the landing page. Name, role, links come from .env (VITE_*).
export const owner = {
  name: import.meta.env.VITE_OWNER_NAME || 'Your Name',
  role: import.meta.env.VITE_OWNER_ROLE || 'Full-Stack Developer',
  github: import.meta.env.VITE_GITHUB_URL || '#',
  email: import.meta.env.VITE_EMAIL || '',
}

export const features = [
  { icon: '📊', title: 'Live dashboard', text: 'Monthly income, expenses, balance and savings rate, a 6-month trend chart and a category breakdown.' },
  { icon: '💳', title: 'Transactions', text: 'Add, edit and delete income and expenses with search, type / category / date filters and pagination.' },
  { icon: '🏷️', title: 'Custom categories', text: 'Colour-coded income and expense categories, created for you on sign-up and fully editable.' },
  { icon: '🎯', title: 'Monthly budgets', text: 'Set a limit per category and watch the progress bar turn amber and red as you approach it.' },
  { icon: '⬇️', title: 'CSV export', text: 'Download your (filtered) transactions as a CSV file for Excel or Google Sheets.' },
  { icon: '🔐', title: 'Secure auth', text: 'Token-based authentication with Laravel Sanctum. Every row is scoped to its owner.' },
]

export const stack = [
  { group: 'Frontend', items: ['Vue 3 (Composition API)', 'Pinia', 'Vue Router', 'Tailwind CSS v4', 'Vite', 'Axios', 'Chart.js'] },
  { group: 'Backend', items: ['Laravel', 'Laravel Sanctum', 'REST JSON API', 'Eloquent ORM', 'Form validation', 'Migrations & seeders'] },
  { group: 'Database', items: ['MySQL', 'Foreign keys & indexes', 'Decimal money columns'] },
]

export const endpoints = [
  ['POST', '/api/register · /api/login', 'Create account / get a token'],
  ['GET', '/api/dashboard?month=YYYY-MM', 'Totals, trend, categories, budgets'],
  ['GET', '/api/transactions', 'Filtered + paginated list'],
  ['POST', '/api/transactions', 'Create (PUT / DELETE on /{id})'],
  ['GET', '/api/transactions/export', 'CSV download'],
  ['GET', '/api/categories', 'CRUD for categories'],
  ['GET', '/api/budgets?month=YYYY-MM', 'Budgets with amount spent'],
]

export const highlights = [
  'Designed a normalised MySQL schema with per-user data isolation, indexes for the common queries and nullable-on-delete rules that never lose transactions.',
  'Built a stateless token API with Sanctum, request validation, throttled auth routes and ownership checks on every resource.',
  'Structured the SPA with Pinia stores per domain, lazy-loaded routes, a route guard, and an Axios interceptor that handles expired tokens.',
  'Reused one filter query for both the list endpoint and the CSV export so they can never disagree.',
]
