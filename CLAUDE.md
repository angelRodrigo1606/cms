# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Laravel 12 Mini CMS for managing website content through an admin interface. Currently manages the homepage H1 title via a key-value configuration system stored in SQLite.

## Commands

### Development
```bash
composer dev          # Starts all services concurrently: Laravel server (8000), queue listener, Pail logs, Vite dev server
composer setup        # Full project setup: install deps, generate key, run migrations, build assets
```

### Testing
```bash
composer test         # Clears config cache and runs Pest tests
./vendor/bin/pest     # Run Pest directly
./vendor/bin/pest tests/Feature/ExampleTest.php  # Run single test file
./vendor/bin/pest --filter "test name"           # Run tests matching name
```

### Code Quality
```bash
./vendor/bin/pint     # Laravel Pint code formatting (PSR-12)
```

### Assets
```bash
npm run dev           # Vite dev server with hot reload
npm run build         # Production build
```

### Laravel Artisan
```bash
php artisan migrate              # Run database migrations
php artisan migrate:fresh        # Drop all tables and re-run migrations
php artisan tinker               # Interactive REPL
```

## Architecture

### Request Flow
```
Route (web.php) → AdminController → Config Model → Blade View
```

### Key Components

- **AdminController** (`app/Http/Controllers/AdminController.php`): Single controller handling all CMS operations
  - `showHome()`: Displays homepage with H1 from database
  - `edit()`: Shows admin form
  - `update()`: Validates and saves configuration

- **Config Model** (`app/Models/Config.php`): Key-value store for CMS settings
  - `Config::get($key, $default)`: Retrieve setting
  - `Config::updateOrCreate()`: Save setting

### Routes
| Method | URI | Action |
|--------|-----|--------|
| GET | `/` | Homepage display |
| GET | `/administrador` | Admin edit form |
| POST | `/administrador` | Save configuration |

### Database
SQLite database at `database/database.sqlite`. Custom `configs` table stores key-value pairs with timestamps.

### Frontend Stack
- Vite 7 for bundling
- Tailwind CSS v4
- Assets compiled to `public/build/`

## Conventions

- Admin interface uses Spanish language
- No authentication middleware on admin routes (development project)
- Configuration values stored in database rather than hardcoded
