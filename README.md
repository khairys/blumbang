# Website Desa Blumbang

[![CI](https://github.com/khairys/blumbang/actions/workflows/ci.yml/badge.svg)](https://github.com/khairys/blumbang/actions/workflows/ci.yml)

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

## Security
- **Safe rich text:** news, announcements, services, and profile pages are written in a rich-text editor. Everything is passed through an HTML sanitizer (`app/Support/SafeHtml.php`, HTML Purifier) before it is shown, so scripts and event handlers in stored content are removed.
- **Map embeds:** only Google Maps embed links are accepted and rendered.
- **No default passwords:** the development seeder reads `ADMIN_SEED_PASSWORD` from `.env` or generates a random one.
- **Automated checks:** GitHub Actions runs the test suite (including XSS tests) and a dependency vulnerability audit on every push.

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
cp .env.example .env         # optionally set ADMIN_SEED_PASSWORD
php artisan key:generate
php artisan migrate --seed   # prints a generated admin password unless ADMIN_SEED_PASSWORD is set
php artisan serve
```

## Author
Designed and developed by [@khairys](https://github.com/khairys).
