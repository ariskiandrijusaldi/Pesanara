# AGENTS.md

Laravel 13 stock `laravel/laravel` skeleton, single package (no monorepo). PHP ^8.3, PHPUnit 12, Vite 8 + Tailwind 4, SQLite. Dev shell is Windows/PowerShell. No custom app code yet (welcome route + example tests only).

## Setup (fresh clone)

```sh
composer setup
```

Runs: `composer install` -> copy `.env.example` -> `.env` -> `key:generate` -> `migrate --force` -> `npm install --ignore-scripts` -> `npm run build`.

Gotcha: `database/database.sqlite` is not committed and `composer setup` does NOT create it — `migrate --force` throws `SQLiteDatabaseDoesNotExistException` until it exists:

```sh
php -r "touch('database/database.sqlite');"
```

Tests use SQLite `:memory:` (never touch `database/database.sqlite`); local browser/dev needs the file above.

## Commands

- `vendor/bin/pint` — Pint formatter (default Laravel preset; no `pint.json`, no composer script, no CI). Run before finishing.
- `composer test` — runs `config:clear`, then `php artisan test`. Single test: `php artisan test --filter=<name>` or `php artisan test tests/Feature/ExampleTest.php`.
- Verification loop: `pint -> test`. No static analysis (PHPStan not a dependency), no CI workflows, no git hooks.
- `composer dev` — `php artisan dev`: `serve` + `queue:listen` + Vite multiplexed (via `concurrently` on Windows). Needs `.env`, `vendor/`, `node_modules/`.
- `npm run dev` / `npm run build` — Vite only.

## Testing quirks

- `phpunit.xml` pins: `APP_ENV=testing`, `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, mail/broadcast null. Use `RefreshDatabase` for DB tests.
- `composer test` clears `bootstrap/cache/config.php` first so cached `.env` cannot override phpunit.xml env vars. Running `vendor/bin/phpunit` directly: clear config yourself after changing `.env`.
- `laravel/pao` (dev dep) rewrites test output for detected AI agents — expect machine-oriented output, not normal PHPUnit rendering.

## Notes

- README and `CLAUDE.md` direct agents to install Laravel Boost (`composer require laravel/boost --dev && php artisan boost:install`). Warning: `boost:install` regenerates this file.
