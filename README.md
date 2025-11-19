# Texas Time Scheduler

Texas Time is a PHP MVC scheduling app that helps Hill Country real estate teams keep appointments aligned to Central Time. It features per-user data isolation, authentication, CSV/JSON/ICS exports, and a FullCalendar-powered UI.

## Requirements

- PHP 8.1+ CLI (ensure it’s on your PATH or set `PHP_BIN=/path/to/php`)
- Composer 2.x
- Node.js 18+ and npm 9+

## Getting Started

1. Verify PHP is discoverable (`php -v`). If not, export `PHP_BIN`.
2. Install dependencies: `composer install && npm install`
3. Provision the database and sample data:
   ```bash
   npm run migrate
   npm run seed -- --random=5
   ```
4. Start the dev server: `npm run dev` (php -S on http://127.0.0.1:4173)

The app reads configuration from `config/config.php` and defaults to SQLite. Per-user scoping is enforced via the authenticated username stored in sessions.

### Authentication

- Default credentials: `admin / texastime`. Override with `APP_USERNAME` / `APP_PASSWORD` env vars.
- All routes except `/login.php` require authentication. Successful logins redirect to the dashboard; `/logout.php` clears the session.

### Database Utilities

- `npm run migrate` ensures the schema (with owner column) exists.
- `npm run seed -- --random=5` wipes appointments and inserts fixtures using the `seed-script` user.

## Data Exports

- `/exports` lets you filter by date range and download CSV, JSON, or ICS files scoped to the signed-in user.
- CSV endpoint: `/exports/download.php?type=appointments_csv&start=YYYY-MM-DD&end=YYYY-MM-DD`
- JSON endpoint: `/exports/download.php?type=appointments_json&…`
- ICS endpoint: `/exports/download.php?type=appointments_ics&alarm_minutes=15` (optionally include reminders)
- Unknown export types return a 404 JSON error with logging.

## Toolchain Commands

All commands run through npm to stay consistent with `AGENTS.md`:

| Command | Description |
| --- | --- |
| `npm run dev` | Serve the app locally via PHP’s built-in server. |
| `npm run lint` | `phpstan` (single process) over `app/` and `public/`. |
| `npm run test` | Pest specs (19+ tests covering auth/exports/cal). |
| `npm run format` | Laravel Pint for PHP styling. |
| `npm run migrate` | Ensures schema exists (owner column included). |
| `npm run seed` | Seeds appointments; supports `-- --random=5`. |

> Composer installs `phpstan/phpstan`, `pestphp/pest`, and `laravel/pint` as dev dependencies. Run `composer install` after pulling the latest main branch to ensure the vendor binaries exist before invoking the scripts above.

## Troubleshooting

- **PHP not found**: ensure `php -v` works; set `PHP_BIN` if running from WSL/Windows.
- **Session errors**: sessions are stored under `storage/sessions`. Make sure the directory is writable.
- **Rate limiting**: calendar POSTs are capped at 20/min/IP. Check `storage/ratelimit.json` or logs if you see 429 errors.
- **Structured logs**: `storage/logs/app.log` captures JSON lines for logins, CRUD actions, and export downloads.
