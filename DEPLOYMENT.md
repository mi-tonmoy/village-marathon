# ভিলেজ ম্যারাথন ২০২৭ — Deployment & Setup Guide

Laravel application for **ভিলেজ ম্যারাথন ২০২৭** (public Bangla site + admin backend with manual bKash verification and manual 5-digit BIB emailing).

## Stack

- **Laravel 13** (PHP ≥ 8.3) — the plan targeted Laravel 11.x, but Laravel 11 is now blocked by Composer security advisories, so the latest stable Laravel was used. Behaviour matches the plan.
- **Blade + Tailwind CSS 4** (Vite 8), Google Fonts (`Hind Siliguri` + `Inter`).
- **Database**: MySQL/MariaDB (production) or SQLite (local default).
- **Mail**: Laravel Mail; `log` locally, Gmail SMTP or a provider in production.

## 1. Local setup

```sh
composer install
copy .env.example .env        # Windows
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open http://127.0.0.1:8000

### Admin login (from `.env`)

| Variable | Default |
|---|---|
| `ADMIN_EMAIL` | `admin@villagemarathon.org` |
| `ADMIN_PASSWORD` | `ChangeMe123!` |

Login at `/login`. **Change the password/email before going live.**

## 2. Environment variables

```
APP_NAME="Village Marathon"
APP_URL=https://your-domain.com
APP_TIMEZONE=Asia/Dhaka

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=village_marathon
DB_USERNAME=...
DB_PASSWORD=...

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM_ADDRESS="contact@villagemarathon.org"
MAIL_FROM_NAME="Village Marathon"

ADMIN_EMAIL=admin@villagemarathon.org
ADMIN_PASSWORD="a-strong-password"
EVENT_CAPACITY=200
```

> For Gmail, enable 2FA and create an **App Password** (~500 emails/day limit). For higher volume use a transactional provider (Resend, SES, Mailgun) — no code changes needed.

Local default stays `MAIL_MAILER=log`, so BIB sending works without credentials (emails appear in `storage/logs/laravel.log`).

## 3. Production deploy

1. Upload the project; point the web root to `public/`.
2. `composer install --no-dev --optimize-autoloader`
3. `php artisan key:generate` (only on first deploy)
4. `php artisan migrate --force`
5. `php artisan db:seed --force` (first deploy only — creates admin, settings, categories)
6. `php artisan storage:link`
7. `npm ci && npm run build` (build assets before uploading, or run on the server)
8. `php artisan config:cache && php artisan route:cache && php artisan view:cache`

### Permissions

`storage/` and `bootstrap/cache/` must be writable by the web server.

### Uploaded payment screenshots

Stored on the `public` disk (`storage/app/public/payment-screenshots`), served via `public/storage`. `php artisan storage:link` is required.

### Queue (optional)

`QUEUE_CONNECTION=database` is the default in `.env`. BIB emails are currently sent **synchronously** so they work without a worker. If you switch to queueing, run:

```sh
php artisan queue:work --tries=3
```

and add a supervisor/cron entry to keep it alive.

## 4. PDF export

The PDF export (`/admin/registrations/export/pdf`) renders a **print-optimised branded Bangla report** and opens the browser print dialog automatically — choose **“Save as PDF”**. This renders Bangla correctly on any host and avoids a headless-Chromium dependency.

If you prefer server-side Browsershot generation later, install `spatie/browsershot` + Node/Chromium and replace `RegistrationController@exportPdf`; the Blade report view is already prepared under `resources/views/pdf/`.

## 5. Content to confirm before launch

These are placeholders seeded in **Settings** (`/admin/settings`) and **Categories**:

- Official logo (currently an SVG monogram `public/images/logo.svg` / `logo-white.svg`).
- Confirmed event **date**, **venue**, **route**.
- bKash **number** and instructions.
- Race categories, distances and **fees**.
- Awards, medical arrangements, participant benefits.
- Real contact email/phone/address and **social URLs**.
- Real event photographs (add to `public/images/` and reference where needed).

## 6. Key routes

| Area | Path |
|---|---|
| Public | `/`, `/about`, `/contact`, `/register`, `/status`, `/gallery`, `/faq` |
| Admin | `/admin` (dashboard, registrations, categories, settings, messages, admins) |
| Login | `/login` |

## 7. Tests

```sh
php artisan test          # 29 feature tests
npm run build             # asset build must succeed
php artisan migrate:fresh --seed
```

Feature tests use an in-memory SQLite database (`phpunit.xml`) and never touch your dev/production data.
