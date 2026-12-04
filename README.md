# SSC Attendance Mobile

An officer attendance application built with Expo, React Native, TypeScript, and a CodeIgniter 4 API. The same backend includes a PHP dashboard and printable attendance reports.

## Features

- Authenticated officer directory with search, add/edit/delete, and validated photo uploads.
- Daily Present, Absent, Late, and Excused statuses, dashboard totals, and historical date filtering.
- Clearing affects the selected officers on the current day; earlier attendance is retained.
- Optional remembered sessions, logout revocation, configurable organization name and logo.
- Shared mobile screens, virtualized rosters, cached images, and polling only while a screen is focused and the app is active.
- Protected web dashboard, CSRF-protected forms, and print history.

## Repository

| Directory | Purpose |
| --- | --- |
| `sscattendance-mobile/` | Expo mobile and web client |
| `sscattendance/` | CodeIgniter API, web dashboard, migrations, and tests |

## Requirements

Use Node.js **22 or newer**, npm, Composer 2, and PHP **8.3** (PHP 8.2+ is allowed by Composer). PHP needs intl, mbstring, fileinfo, and either MySQLi or SQLite3. Tests use isolated in-memory SQLite. MySQL 8 is the default application database.

### 1. Start the backend

Run from `sscattendance/`:

~~~sh
composer install
cp .env.example .env
~~~

On PowerShell, use `Copy-Item .env.example .env`. Enter your own database credentials and create an empty database named `sscattendance`. Alternatively, use the SQLite settings in the example; a relative filename is placed in `writable/`.

~~~sh
php spark migrate --all
php spark attendance:admin admin@example.com
php spark serve --host 0.0.0.0 --port 8080
~~~

The admin command asks for a password of at least 12 characters. It can also read `SSC_ADMIN_PASSWORD` from the process environment. It creates an account or resets that email's password and revokes its API sessions. No shared default credentials are included.

For an empty demonstration database, optionally run `php spark db:seed DemoSeeder`. This adds three fictional officers and refuses to seed over an existing roster.

Open the PHP dashboard at `http://localhost:8080`. Configure the web server document root as `sscattendance/public` in production, keep runtime/upload directories writable, use HTTPS, and set `CI_ENVIRONMENT=production`.

### 2. Start the client

Run from `sscattendance-mobile/`:

~~~sh
npm ci
cp .env.example .env
npm run web
~~~

Set `EXPO_PUBLIC_API_URL` to the backend origin. Defaults are localhost:8080 for web/iOS and 10.0.2.2:8080 for the Android emulator. A physical phone needs your computer's reachable LAN address or an HTTPS backend. Restart Expo after changing environment variables.

`npm start` launches the Expo development server; `npm run android` and `npm run ios` target their respective devices/simulators. Use a development build or an Expo Go version compatible with SDK 53. Building an iOS application requires macOS/Xcode or a remote build service.

Browser requests are allowed from localhost:8081 and 127.0.0.1:8081 by default. Set `CORS_ALLOWED_ORIGINS` to a comma-separated list for other web origins.

### 3. Verify

~~~sh
# sscattendance/
composer test
composer audit

# sscattendance-mobile/
npm run typecheck
npm run lint
npx expo install --check
npm run build:web
npm audit
~~~

GitHub Actions runs backend and client checks on pushes and pull requests.

## Existing installations

Back up your database before applying migrations. Original attendance rows without dates remain undated; the application does not invent historical dates. Existing plaintext passwords must be reset with `attendance:admin` before sign-in. Existing API clients must use bearer authentication. Review the migration files in `sscattendance/app/Database/Migrations/` before switching an existing installation.

Local environment files, SQL dumps, officer uploads, databases, dependencies, logs, and the original nested Git metadata are excluded from publication. Dependencies are installed from the committed lockfiles.

## Dependency status

The client remains on Expo SDK 53. Its current audit reports **22 moderate and 1 high** findings in the dependency tree; the high finding is Metro's `image-size@1.2.1`. Several remaining fixes require an Expo/toolchain upgrade. Patched PostCSS, tar, and brace-expansion are pinned through overrides, and a small Metro adapter provides Router 5's named import shape with maintained query-string 10. These findings are documented rather than suppressed.

## License

The repository's original Apache-2.0 license is retained in [LICENSE](LICENSE). The CodeIgniter starter's MIT notice remains in [sscattendance/LICENSE](sscattendance/LICENSE). Third-party dependencies retain their own licenses.
