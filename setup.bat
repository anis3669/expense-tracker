@echo off
REM One-time setup (Windows): creates the Laravel project in .\backend and copies the app code into it.
REM Requires: PHP 8.2+, Composer, Node 20+, MySQL.
cd /d "%~dp0"
if not exist backend (
  call composer create-project laravel/laravel backend
  pushd backend
  call php artisan install:api --no-interaction
  popd
)
xcopy /E /Y /I backend-src backend >nul
echo.
echo Backend code copied. Next:
echo   1. Create a MySQL database named expense_tracker
echo   2. Edit backend\.env  (see docs\SETUP.md, section "Database")
echo   3. cd backend ^&^& php artisan migrate:fresh --seed ^&^& php artisan serve
echo   4. cd frontend ^&^& npm install ^&^& npm run dev
