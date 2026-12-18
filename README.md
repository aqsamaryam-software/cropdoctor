# CropDoctor

CropDoctor is a Laravel application for farmer accounts, crop-photo checks, scan history, and general soil-based crop suggestions.

## Requirements

- PHP 8.2 or newer with GD and SQLite/PDO SQLite enabled
- Composer
- Node.js and npm

## Run locally

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open the URL printed by `php artisan serve`. To create the first administrator, register an account and set its `role` to `admin` in the `users` table. New registrations are farmers by default.

Run the automated checks with `php artisan test`.

## Features

- Sign-up, sign-in, and sign-out backed by Laravel sessions and the database
- Authenticated crop-photo checks with saved results and paginated history
- Soil, growing-season, and water-based general crop suggestions in English and Urdu
- Voice-assisted selections and spoken results where supported by the browser
- Admin dashboard for reviewing scans and managing the disease reference list

Crop-photo results use a basic color-based estimate, not an AI model or confirmed diagnosis. Crop suggestions are educational starting points, not guarantees. Consult a local agriculture expert before treatment or planting decisions.

## Deployment

This application requires a PHP host with writable Laravel storage, a configured database, the GD extension, and the web document root pointed at `public/`. After deployment, run `php artisan migrate --force` and `php artisan storage:link` from the application root. Set a unique `APP_KEY`, `APP_URL`, and production database/session settings in the host environment; never commit `.env`. GitHub Pages cannot run the PHP application. The optional Azure deployment workflow requires the `AZURE_WEBAPP_NAME` repository variable and `AZURE_WEBAPP_PUBLISH_PROFILE` secret, plus those Laravel production settings in App Service configuration.
