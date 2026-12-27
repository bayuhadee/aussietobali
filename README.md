# AussieToBali

Laravel landing page for AussieToBali. No database is needed.

## Run locally

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Use `npm run dev` while editing styles or scripts, and `php artisan test` to run the tests.

## Where to edit

- `.env`: WhatsApp number, email and office address
- `config/aussietobali.php`: packages, prices, photos, services, reviews and social links
- `config/service_pages.php`: text, SEO title and FAQ of each service page
- `AUSSIETOBALI_IDR_RATE` in `.env`: rupiah per AUD 1, used for the approximate IDR prices (default 12000)
- `config/package_pages.php`: text, photos, itinerary and FAQ of each tour package
- `config/home_new.php`: the draft home page at `/home-new`, hidden from Google. Add real team members and vehicles here
- `resources/views/sections/`: one Blade file per page section

The footer shows visitors for today, this month and this year. The totals are kept in `storage/app/private/visitors.json`; keep that file when you update the site.

Reviews and the guest count marked `'verified' => false` show only when `APP_ENV=local`.

## Going live

The hosting has no terminal, so `public/build` is kept in Git. Run `npm run build` before each commit that changes styles, scripts or views.

Set `APP_ENV=production`, `APP_DEBUG=false` and `APP_URL` (the full `https://` address, used for the canonical link, share image and sitemap). Set `AUSSIETOBALI_CONTACT_CONFIRMED=true` once the email and address are real. Add `Sitemap: https://your-domain/sitemap.xml` to `public/robots.txt`. Point the web root to `public/`, then run `php artisan optimize`. Run it again after each change to `.env` or `config/`.
