# Student Activities Platform — Laravel (Blade)

Laravel 12 + Blade port of the Next.js app in the parent folder. Pages, styles, behaviour and the
JSON API keep the same URLs, markup, Tailwind classes and response shapes as the original.

## Requirements

- PHP 8.2+ with `pdo_pgsql` (or `pdo_sqlite` for a quick local run), `intl`, `mbstring`
- Composer, Node 20+
- PostgreSQL (same engine as the original) — or SQLite for local development

## Setup

```bash
composer install
cp .env.example .env          # PostgreSQL by default; switch DB_CONNECTION=sqlite for a quick local run
php artisan key:generate
php artisan migrate --seed    # creates every table from src/db/schema.ts + demo data
npm install
npm run build                 # or `npm run dev` while working on the front end
php artisan serve             # http://127.0.0.1:8000  → redirects to /ar
```

Copy the original `public/images` assets (`hero-bg.jpg`, `news-*.jpg`, `library-*.jpg`, `ai-robot.png`)
into `public/images/` — they were not part of the Next.js source folder.

Demo logins are the same as before (shown on `/ar/login`), e.g. `admin@platform.edu.sa` / `admin123`.

## How the original maps to Laravel

| Next.js | Laravel |
|---|---|
| `src/app/[lang]/**/page.tsx` | `routes/web.php` (`/{lang}/…`) + `resources/views/pages`, `resources/views/admin` |
| `src/components/**` | Blade components in `resources/views/components` |
| `"use client"` state (useState/useEffect) | Alpine.js components in `resources/js/public.js`, `resources/js/admin.js` |
| framer-motion | `@motion([...])` Blade directive + `resources/js/motion.js` (same durations/delays) |
| lucide-react | `@icon('name', 'classes')` → inline SVG from lucide-static (`resources/icons.php`) |
| recharts donut | Chart.js (lazy-loaded on the admin dashboard) |
| `src/app/api/**/route.ts` | `app/Http/Controllers/Api/**` — same paths and JSON payloads |
| `src/middleware.ts` (locale redirect) | `Route::fallback` in `routes/web.php` |
| `demo_session` cookie | Laravel session (`App\Support\DemoSession`) |
| Drizzle schema | `database/migrations/2025_01_01_000000_create_platform_schema.php` |
| `src/dictionaries/*.json` | `resources/dictionaries/*.json` (`App\Support\Dict`) |
| `globals.css` + Tailwind v4 | `resources/css/app.css` (Tailwind 4.1.17 via Vite) |

## Intentional differences from the original

- All `/api/admin/*` endpoints require an admin session (several were unauthenticated before);
  state-changing requests are CSRF-protected (the front end sends the token automatically).
- Passwords stored in `platform_users` are hashed; API responses no longer include them.
- The inline status dropdowns on Plans and Achievements only update the status
  (previously they also wiped the plan's vision/goals or the achievement's school, year, category, etc.).
- Removing the attached file in the plan edit form now really removes it.
