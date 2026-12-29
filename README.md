# DOCTOR'S ROOM Website

Laravel 13 website for DOCTOR'S ROOM, a subsidiary healthcare initiative of Omenaa Foundation.

## Docker setup

Requirements: Docker Desktop.

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec app php artisan storage:link
```

Open:

- Website: http://localhost:8000
- phpMyAdmin: http://localhost:8082
- Vite development server: http://localhost:5173

Database credentials:

- Database: `doctors_room`
- User: `doctors_room`
- Password: `doctors_room`
- Root password: `root`

The Vite service installs npm dependencies automatically.

### Admin portals

Set `ADMIN_PASSWORD` and `SUPERADMIN_PASSWORD` in the private `.env` file, then create the initial accounts:

```bash
docker compose exec app php artisan db:seed --class=AdminAccountSeeder
```

The default account emails are `admin@doctorsroom.com` and `crepindale@gmail.com`. Sign in at `/admin/login` or `/superadmin/login`. Both roles can upload, order, and delete hero images for every public page from the portal sidebar. Keep the temporary passwords out of source control and replace them before exposing the site publicly.

To rotate either password, update the corresponding private `.env` value and run the same seeder again.

## Local setup

PHP 8.3 or newer and Composer are required.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

Open http://localhost:8000.

## Localization and dates

The locale switch is persisted in the Laravel session. Supported locales are English (`en`) and Polish (`pl`).

Use `App\Support\Clinic::formatDate()` for `dd/mm/yyyy` date formatting.
