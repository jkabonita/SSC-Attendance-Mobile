# SSC Attendance API and web dashboard

This directory contains the PHP backend for SSC Attendance Mobile. Start with the [repository setup guide](../README.md).

~~~sh
composer install
# Copy .env.example to .env and configure your database.
php spark migrate --all
php spark attendance:admin admin@example.com
php spark serve --port 8080
~~~

Composer creates empty runtime directories after installation; it does not create credentials or modify application data. Do not serve this directory directly: the HTTP document root is `public/`.

Run `composer test` for the SQLite regression suite and `composer audit` to check installed dependencies. See [API documentation](../docs/API.md) and [migration notes](../docs/MIGRATION.md).
