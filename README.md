# Hutan GUGUGAGA — Unified Forestry Statistics Portal

Consolidated public forestry data portal built with Laravel, Blade, and SQLite to resolve figure discrepancies, missing cutoff dates, and duplicate dataset portals (`kehutanan.go.id`, `statistik.kehutanan.go.id`, and `forestix.nebulasolution.net`).

## Features (`v0.1` Slice)
- Single unified catalog for baseline Indonesian forestry indicators (`KE-18`)
- Explicit reporting periods / cutoff dates alongside statistical figures (`KE-2`)
- Direct dataset source citations and verifiable links per indicator (`KE-11`)

## Local Setup
1. `composer install`
2. `cp .env.example .env && php artisan key:generate`
3. `touch database/database.sqlite && php artisan migrate --seed`
4. `php artisan serve` (or run `php artisan test` to verify feature tests)
