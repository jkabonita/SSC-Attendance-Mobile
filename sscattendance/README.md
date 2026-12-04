# Backend: SSC Attendance API and dashboard

This directory contains the CodeIgniter 4 API and browser-based administration dashboard for [SSC Attendance](../README.md). The root README is the setup guide and documents the API routes, environment settings, checks, and production notes.

## Quick start

From this directory:

```sh
composer install
```

Copy `.env.example` to `.env`, configure the database, then run:

```sh
php spark migrate --all
php spark attendance:admin admin@example.com
php spark serve --port 8080
```

The admin command prompts for a password of at least 12 characters. The dashboard and API are served from the `public/` document root. Do not serve the project directory itself. For a physical phone on your trusted LAN, bind the dev server with `php spark serve --host 0.0.0.0 --port 8080` and use the computer's LAN address.

## Development checks

```sh
composer validate --no-check-publish
composer audit
composer test
```

See the root [local setup and verification guide](../README.md#run-locally) and the [migration directory](app/Database/Migrations/). Keep real environment files, databases, uploads, and runtime data out of version control.
