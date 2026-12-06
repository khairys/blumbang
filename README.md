# Website Desa Blumbang

A village information portal and content management system for Desa Blumbang, built during my UNDIP Community Service Program (KKN) in 2026. Village officials can manage all content without technical help after the program ends.

The site also hosts the program's educational content on processed corn products as part of a stunting-prevention campaign.

## Features
**Public website** (no login required)
- Village profile, news (with categories), and announcements
- Public service information
- Village potential catalogue
- Dedicated corn potential and processed-products section with stunting-prevention education

**Admin dashboard** (authenticated)
- CRUD management for news, categories, announcements, services, village potential, and corn products
- Editable village profile and website settings
- Dashboard overview

## Tech stack
PHP 8.3 · Laravel 13 · Laravel Breeze (auth) · Blade · Tailwind CSS · Vite · SQLite (default) or MySQL · PHPUnit

## Documentation
The project was planned before implementation. The planning documents (Indonesian) are in the repository root:

| File | Contents |
|---|---|
| `1requirement.md` | Requirement analysis: background, goals, scope, users |
| `2systemdesign.md` | System design: architecture, modules, navigation, access rights, MVP scope |
| `3database.md` | Database design |
| `4development_plan.md` | Development plan |
| `5pedoman.md` | Content guidelines for village officials |

## Running locally
```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Author
Designed and developed by [@khairys](https://github.com/khairys).
