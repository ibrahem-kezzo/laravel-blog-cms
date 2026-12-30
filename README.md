# Laravel Blog CMS

A multi-author blog CMS with a public-facing website and an admin dashboard. It includes article publishing, category and tag management, comments, contact messages, user management, roles, permissions, and site settings.

## Key Features

### Public Website

- Browse published articles and categories.
- View article details, related articles, and approved comments.
- Submit comments and contact messages.
- View author profiles and published articles.

### Admin Dashboard

- Create, edit, publish, and manage articles and categories; assign tags to articles.
- Manage users, roles, and permissions.
- Review comments and contact messages.
- Configure website settings and upload article content images.

## Tech Stack

Manifest version requirements (Composer and npm semver ranges):

| Component | Requirement |
| --- | --- |
| PHP | `^8.2` |
| Laravel Framework | `^12.0` |
| Laravel Breeze (development) | `^2.3` |
| Spatie Laravel Permission | `^6.24` |
| Intervention Image | `^3.11` |
| Tailwind CSS | `^3.1.0` |
| Tailwind CSS Vite plugin | `^4.0.0` |
| Alpine.js | `^3.4.2` |
| Vite | `^7.0.7` |

The admin dashboard also ships Bootstrap-based assets under `public/dashboard/`.

## Architecture & Engineering Highlights

- **Separation by interface:** public pages are served by website controllers and Blade views; authenticated admin routes are grouped under `/admin`.
- **Article data access:** `ArticleRepositoryInterface` is bound to `EloquentArticleRepository`. Article listing, detail, and related-article results are cached for 12 hours; searches bypass the listing cache.
- **Services:** application services handle articles, categories, comments, contacts, dashboard statistics, permissions, roles, settings, uploads, users, and website settings.
- **Authorization:** policies exist for articles, categories, comments, contacts, permissions, roles, tags, and users. Admin routes also require authentication and dashboard access.
- **Model behavior:** `HasSlug` generates unique slugs; `HasMedia` stores model-associated files and metadata; `FilterableTrait` provides query search filtering. `ArticleObserver` clears cache after article create, update, and delete.
- **Helpers:** `upload()` resolves the `UploadInterface`; `setting_get()` and `setting_set()` access site settings. Settings are cached for 24 hours and dashboard statistics for 1 hour.
- **Uploads:** `UploadService` centralizes file uploads, returns storage URLs, and supports model-associated media upload and deletion.
- **RBAC:** Spatie Laravel Permission is included in `composer.json`, and its permission migrations are already in `database/migrations/`.
- **Seed data:** migrations and seeders provide the application tables, default roles and accounts, and sample content.

## Default Seeded Accounts

Set `SEEDER_DEFAULT_PASSWORD` in `.env` before running the seeders. The same configured password is used for these three accounts. If unset or blank, the seeders generate random passwords.

| Role | Email | Password |
| --- | --- | --- |
| Super admin | `admin@example.com` | `SEEDER_DEFAULT_PASSWORD` or random |
| Editor | `editor@example.com` | `SEEDER_DEFAULT_PASSWORD` or random |
| Moderator | `moderator@example.com` | `SEEDER_DEFAULT_PASSWORD` or random |

## Local Setup

Requirements: PHP 8.2+, Composer, Node.js, npm, and a database configured in `.env`.

```bash
git clone https://github.com/ibrahem-kezzo/laravel-blog-cms.git
cd laravel-blog-cms
cp .env.example .env
composer install
php artisan key:generate
npm install
npm run build
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Configure the `DB_*` values and optionally `SEEDER_DEFAULT_PASSWORD` in `.env` before migrating and seeding. The repository includes the Spatie permission migrations, so no additional package installation or migration publishing step is required.

Run the test suite with:

```bash
php artisan test
```

## Project Structure

```text
app/
├── Helpers/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   └── Website/
│   └── Requests/
├── Interfaces/
├── Models/
├── Observers/
├── Policies/
├── Repositories/
├── Services/
├── Traits/
└── Providers/
routes/
├── admin.php
├── auth.php
├── console.php
└── web.php
```

Database migrations, factories, and seeders are in `database/`; feature and unit tests are in `tests/`.

<!--
## Screenshots

Add screenshots here.
-->
