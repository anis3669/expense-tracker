#!/usr/bin/env bash
# One-time setup: creates the Laravel project in ./backend and copies the app code into it.
# Requires: PHP 8.2+, Composer, Node 20+, MySQL.
set -e
cd "$(dirname "$0")"

if [ ! -d backend ]; then
  composer create-project laravel/laravel backend
  (cd backend && php artisan install:api --no-interaction)
fi

cp -r backend-src/. backend/

echo
echo "Backend code copied. Next:"
echo "  1. Create a MySQL database named expense_tracker"
echo "  2. Edit backend/.env  (see docs/SETUP.md, section 'Database')"
echo "  3. cd backend && php artisan migrate:fresh --seed && php artisan serve"
echo "  4. cd frontend && npm install && npm run dev"
