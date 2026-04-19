# Legacy Laravel 5.8 -- Migration Demo

**Purpose:** Demo codebase for MeetLoyd code migration tours.

## Stack
- PHP 7.2
- Laravel 5.8
- MySQL 5.7
- Bootstrap 4 + jQuery

## Known Tech Debt
- No API authentication (session-based only)
- Old accessor syntax (getFullNameAttribute)
- Manual validation in controllers (no FormRequest)
- Blade @section/@yield (no components)
- Deprecated helpers (str_slug, array_get)
- Minimal test coverage (~15%)
- No TypeScript, no frontend build pipeline

## Migration Target
Laravel 12, PHP 8.3, Sanctum auth, Blade components, typed properties.

## Size
~3,000 LOC across 8 modules.

---
*This codebase is intentionally frozen at Laravel 5.8 patterns for migration demonstration purposes.*
