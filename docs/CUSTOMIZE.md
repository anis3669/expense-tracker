# Make the portfolio yours
1. `frontend/.env`: `VITE_OWNER_NAME`, `VITE_OWNER_ROLE`, `VITE_GITHUB_URL`, `VITE_EMAIL`, `VITE_CURRENCY` (e.g. `NPR`, `USD`, `EUR`).
2. `frontend/src/data/portfolio.js`: feature cards, tech stack chips, API table, engineering highlights.
3. `frontend/src/views/LandingView.vue`: layout and the hero text. Add real screenshots by placing images in `frontend/public/` and using `<img src="/shot.png">`.
4. Brand name "Spendly": search and replace in `index.html`, `LandingView.vue`, `AppLayout.vue`, auth views.
5. Colours: the UI uses Tailwind's `indigo` as the accent; replace `indigo-` with another palette name project-wide.
