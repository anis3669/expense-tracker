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
