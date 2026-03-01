# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**Discover Pwani** (pwani.ve.ke) — a unified digital platform for Kenya's six coastal counties (Mombasa, Kwale, Kilifi, Tana River, Lamu, Taita Taveta). Covers tourism, business directory, cultural heritage, education, government services, and community engagement.

## Tech Stack

- **Backend:** Laravel 12 (PHP 8.5), Livewire 4
- **Admin Panel:** Filament v5 with Shield (RBAC via spatie/laravel-permission)
- **Frontend:** TailwindCSS + Blade
- **Database:** MySQL 8.x (`discover_pwani`)
- **Cache/Sessions:** Database (Redis ready — switch `CACHE_STORE=redis` in `.env` when available)

## Commands

```bash
# Development
composer install && npm install
php artisan serve
npm run dev

# Database
php artisan migrate
php artisan db:seed
php artisan migrate:fresh --seed   # Reset everything

# Testing
php artisan test
php artisan test --filter=SomeTest

# Code Quality
./vendor/bin/pint

# Filament
php artisan make:filament-resource ModelName --generate --view
php artisan make:filament-widget WidgetName --stats-overview
```

## Architecture

### Multi-Tenant Design
Content is scoped by `county_id` column (row-level tenancy). The 6 counties are seeded via `CountySeeder`. All major models (Attraction, Business, Event, Accommodation, Article, Institution, Service) belong to a County.

### Core Models
| Model | Key Fields | Relationships |
|-------|-----------|---------------|
| County | name, slug, county_code, capital, lat/lng | hasMany: attractions, businesses, events, accommodations, articles, institutions, services |
| Category | name, slug, type, parent_id | self-referential parent/children, hasMany on typed models |
| Attraction | name, county_id, category_id, lat/lng, status | belongsTo: county, category; morphMany: reviews |
| Business | name, county_id, listing_tier, is_verified, status | belongsTo: county, category; morphMany: reviews |
| Accommodation | name, county_id, star_rating, price_from/to | belongsTo: county, category; morphMany: reviews |
| Event | name, county_id, starts_at, ends_at, is_free | belongsTo: county, category |
| Article | title, county_id, author_id, type, status | belongsTo: county, category, author(User) |
| Institution | name, county_id, type, is_verified | belongsTo: county, category |
| Service | name, county_id, type, department | belongsTo: county, category |
| Review | reviewable (morph), rating, status | morphTo: reviewable; belongsTo: user |

### Category Types
Categories are polymorphic via `type` field: `attraction`, `business`, `accommodation`, `event`, `article`, `institution`, `service`.

### Filament Admin Panel
- **URL:** `/admin`
- **Login:** `admin@pwani.ve.ke` / `password`
- **Navigation Groups:** MASTER DATA, TOURISM, BUSINESS & ECONOMY, CONTENT, SERVICES
- **v5 Structure:** Resources use separate `Schemas/`, `Tables/`, `Pages/` directories per resource
- **Authorization:** Filament Shield with `super_admin` and `panel_user` roles

### Status Conventions
- Content statuses: `draft`, `pending`, `published`
- Business statuses: `pending`, `published` (require verification)
- Review statuses: `pending`, `approved`, `rejected`
- `is_featured` boolean for homepage/highlighted content

### Seeders
- `CountySeeder` — 6 coastal counties with geo-coordinates
- `CategorySeeder` — 41 categories across 7 types
- `ShieldSeeder` — super_admin role with all permissions, assigns to admin user
