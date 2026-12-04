# SSC Attendance

[![Application checks](https://github.com/jkabonita/SSC-Attendance-Mobile/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/jkabonita/SSC-Attendance-Mobile/actions/workflows/ci.yml)

A mobile-first attendance management system for student council officers. The repository contains an Expo / React Native client, a CodeIgniter 4 API, and a browser-based administration dashboard with printable reports.

## What it includes

- **Officer management:** searchable roster, add/edit/delete, and validated photo uploads.
- **Attendance:** mark officers Present, Absent, Late, or Excused; review historical dates; clear selected statuses for today without erasing earlier records.
- **Dashboard:** daily totals and attendance summaries.
- **Admin tools:** protected web dashboard, configurable organization name and logo, and print history.
- **Mobile sessions:** bearer-token authentication, optional remembered sessions, and server-side logout revocation.
- **Web client:** the same Expo app can run in a browser or be exported as a static web build.

## Project layout

| Path | Description |
| --- | --- |
| [`sscattendance-mobile/`](sscattendance-mobile/) | Expo, React Native, TypeScript, and Expo Router client |
| [`sscattendance/`](sscattendance/) | CodeIgniter API, admin dashboard, migrations, and PHP tests |
| [`.github/workflows/ci.yml`](.github/workflows/ci.yml) | Backend and client checks run on pushes to `main` and pull requests |

## Requirements

- **Node.js 22+** and npm
- **PHP 8.3 recommended** (Composer allows PHP 8.2+), Composer 2, and PHP extensions `intl`, `mbstring`, and `fileinfo`
- **MySQL 8** for a typical installation, with the `mysqli` PHP extension; SQLite is also supported
- For the backend test suite: SQLite3 and PDO SQLite PHP extensions

## Run locally

Start the API first, then the client. Keep each process running in its own terminal.

### 1. Configure and start the backend

From the repository root:

```sh
cd sscattendance
composer install
```

Copy the example environment file to `.env`:

```sh
# macOS / Linux
cp .env.example .env

# PowerShell
Copy-Item .env.example .env
```

Edit `.env` with your database settings. With MySQL, create an empty database first, for example:

```sql
CREATE DATABASE sscattendance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Then run the migrations, create an administrator, and start the development server:

```sh
php spark migrate --all
php spark attendance:admin admin@example.com
php spark serve --port 8080
```

The admin command prompts for a password (minimum 12 characters). It creates the account if it does not exist, or resets its password and revokes that account's API sessions. Do not put the admin password in a committed file. For an empty demo database, `php spark db:seed DemoSeeder` adds three fictional officers; it does not create an administrator and refuses to seed over an existing roster.

The dashboard is served at `http://localhost:8080`. For local development without MySQL, change the database driver and filename in `.env` to the SQLite settings shown in `.env.example`.

### 2. Configure and start the client

In a second terminal, from the repository root:

```sh
cd sscattendance-mobile
npm ci
```

Copy the client environment example:

```sh
# macOS / Linux
cp .env.example .env

# PowerShell
Copy-Item .env.example .env
```

Set `EXPO_PUBLIC_API_URL` in `.env`, then launch the client:

```sh
npm run web       # browser
npm run android   # Android emulator/device
npm run ios       # iOS simulator/device (macOS with Xcode)
```

The example URL is `http://127.0.0.1:8080`. For the Android emulator, use `http://10.0.2.2:8080`. For a physical device, use the computer's reachable LAN address or an HTTPS API URL. Bind the development server to the LAN with `php spark serve --host 0.0.0.0 --port 8080` only when needed, and allow access only on a trusted network. Restart Expo after changing `.env`.

The API allows browser requests from `http://localhost:8081` and `http://127.0.0.1:8081` by default. If your web client runs from another origin, add it to the comma-separated `CORS_ALLOWED_ORIGINS` value in the backend `.env`. Native app requests are not subject to browser CORS rules.

### Environment settings

| Setting | Used by | Purpose |
| --- | --- | --- |
| `database.default.hostname`, `database.default.database`, `database.default.username`, `database.default.password`, `database.default.port` | Backend | Database connection |
| `database.default.DBDriver` | Backend | `MySQLi` or `SQLite3` |
| `CI_ENVIRONMENT` | Backend | Use `development` locally and `production` when deployed |
| `app.baseURL` | Backend | Public base URL of the API and dashboard |
| `app.appTimezone` | Backend | Timezone used for application dates; set this to the organization’s timezone |
| `CORS_ALLOWED_ORIGINS` | Backend | Comma-separated allowed browser origins |
| `EXPO_PUBLIC_API_URL` | Client | Backend origin, such as `http://127.0.0.1:8080` |

`EXPO_PUBLIC_*` values are bundled into the client and are **not secrets**. Never place database credentials, admin passwords, or private API keys in client environment variables. Keep real `.env` files uncommitted.

## API overview

The API is rooted at `/api`. `POST /api/login` issues a bearer token; `GET /api/settings` is public. The remaining routes require `Authorization: Bearer <token>`.

| Method | Endpoint | Purpose |
| --- | --- | --- |
| `POST` | `/api/login` | Authenticate an officer/admin and issue a token |
| `GET` | `/api/settings` | Read public organization settings |
| `GET` | `/api/me` | Read the authenticated user |
| `POST` | `/api/logout` | Revoke the current token |
| `GET` | `/api/dashboard` | Read dashboard summary and today's roster |
| `GET` | `/api/officers` | List officers |
| `GET` | `/api/officers/{id}` | Read one officer |
| `POST` | `/api/officers` | Add an officer |
| `PUT` | `/api/officers/{id}` | Update an officer |
| `DELETE` | `/api/officers/{id}` | Delete an officer |
| `POST` | `/api/attendance/record` | Record an attendance status |
| `GET` | `/api/attendance/view?date=YYYY-MM-DD` | Read attendance for a date |
| `POST` | `/api/attendance/clear` | Clear selected statuses for today |
| `POST` | `/api/upload` | Upload an officer photo |
| `POST` | `/api/settings/system-name` | Update the organization name |

The route definitions in [`sscattendance/app/Config/Routes.php`](sscattendance/app/Config/Routes.php) are the source of truth for the API contract.

## Checks

These are the core checks used by GitHub Actions. CI also lints PHP files with `php -l`. Run backend commands from `sscattendance/` and client commands from `sscattendance-mobile/`.

```sh
# Backend
composer validate --no-check-publish
composer audit
composer test
find app tests scripts -name '*.php' -print0 | xargs -0 -n1 php -l

# Client
npm run typecheck
npm run lint
npx expo install --check
npm run build:web
```

The PHP test suite uses isolated SQLite databases. To review client dependency advisories separately, run `npm audit`. The current lockfile has known advisories, including a high-severity `image-size` finding in the Expo/Metro dependency tree. Review Expo/Metro-compatible updates before release and do not apply breaking dependency upgrades blindly. The dependency audit is separate from the checks configured in GitHub Actions.

## Existing installations

Before upgrading an existing database, make a backup and review the files under [`sscattendance/app/Database/Migrations/`](sscattendance/app/Database/Migrations/). Attendance rows created before date tracking was introduced remain undated; the application does not invent historical dates. If an installation has legacy plaintext passwords, reset affected accounts with `php spark attendance:admin <email>` before allowing sign-in. Existing API clients must use bearer-token authentication.

## Production notes

- Set the web server document root to `sscattendance/public`; do not expose the repository root or `writable/` directory.
- Configure production database credentials and `CI_ENVIRONMENT=production` outside source control.
- Use HTTPS, restrict browser origins with `CORS_ALLOWED_ORIGINS`, and ensure only required runtime/upload directories are writable.
- `php spark serve` is for development; use a production web server and PHP runtime for deployment.

## License

The repository is licensed under Apache-2.0; see [`LICENSE`](LICENSE). The CodeIgniter starter notice in [`sscattendance/LICENSE`](sscattendance/LICENSE) remains MIT. Third-party dependencies retain their respective licenses.
