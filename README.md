# University Student Management System

> Implementation status: an evolving, database-backed SMS is present. Phase 0
> baseline and substantial Phase 1/academic work are implemented, but remaining
> modules and final acceptance checks are tracked in `PROJECT_PROGRESS.md`.

A database-driven university management application built with PHP 8, PDO, MySQL, Vanilla JavaScript, and responsive CSS.

## Features

- Secure role-based authentication for administrators, instructors, and students
- Student, instructor, department, and course management
- Transaction-safe course enrollment with capacity enforcement
- Configurable grading rules and grade audit logging
- Attendance recording and percentage calculations
- Role-specific dashboards with database statistics
- Printable student transcripts
- Database-backed notifications and audit logs
- CSRF protection, password hashing, prepared statements, session expiration, and server-side authorization
- Premium responsive SaaS interface with reusable PHP components and database-driven dashboard charts
- Consistent enterprise management tables, row action menus, responsive forms, empty states, and secure account recovery screens

## Requirements

- Ubuntu Linux
- PHP 8.1 or newer with `pdo_mysql`, `mbstring`, and `openssl`
- MySQL 8
- Git

## Installation

```bash
sudo apt update
sudo apt install php php-cli php-mysql php-mbstring mysql-server
chmod +x scripts/install.sh scripts/serve.sh
./scripts/install.sh
```

The installer creates the `sms` database, seed data, and `sms_app` database user. It uses `sudo -A` for MySQL administration.

Default administrator:

- Email: `admin@sms.local`
- Password: `Admin@123`

Change this password immediately after the first login.

## Configuration

Environment variables override the defaults in `app/Config/config.php`:

```bash
export DB_HOST=127.0.0.1
export DB_PORT=3306
export DB_NAME=sms
export DB_USER=sms_app
export DB_PASSWORD=sms_app_password
```

Copy `.env.example` for a reference list. This application reads process environment variables; use your service manager or shell to export them.

## Run

```bash
./scripts/serve.sh
```

Open `http://127.0.0.1:8000`.

For Apache, point the document root to `public/` and enable `mod_rewrite`.

## Test

```bash
php tests/run.php
```

The test runner mutates and deletes test records. Run it only against an
isolated test database; never against `sms` or real application data:

```bash
DB_NAME=sms_isolated_test php tests/run.php
```

The runner verifies duplicate constraints, authentication, enrollment
capacity, duplicate enrollment, and grade bounds.

## Passkey authentication

Install PHP dependencies:

```bash
cd /home/lv/SMS
composer install
```

Passkey support uses `lbuchs/webauthn`. It is additive: password login remains
available. Register a passkey only on an HTTPS origin or a browser-trusted local
origin such as `localhost`/`127.0.0.1`. Apply the reversible
`20261218_009_webauthn_credentials` migration explicitly after backup:

```bash
php scripts/migrate.php status
php scripts/migrate.php up
```

## Phase 1 migrations

Review and apply migrations explicitly:

```bash
php scripts/migrate.php status
php scripts/migrate.php up
```

Back up `sms` before applying migrations. The web application does not run
migrations automatically.

## XAMPP/Apache

On XAMPP, place or link the project outside a public web root if possible and
set Apache's document root to `/path/to/SMS/public`. Enable `mod_rewrite`,
configure PHP PDO MySQL support, and provide DB settings through the web
server environment or `app/Config/config.php` development defaults. Do not
commit production passwords.

## Known credential limitation

The live `admin@sms.local` hash present in `sms` did not verify against the
documented `Admin@123` value during prior authorized smoke testing. No password
was reset or overwritten. An authorized operator must verify or provision
demo credentials before claiming all-role demo login is ready.

## Progress

See `PROJECT_PROGRESS.md` for completed, remaining, modified, tested, and
next-step work. Existing detailed audit and baseline documents are under
`docs/`.

## Project structure

```text
app/
  Config/       Configuration
  Controllers/  HTTP request handlers
  Core/         Router, session, CSRF, database, validation
  Models/       PDO data access and business logic
database/       Schema, seed, and initialization SQL
public/         Web entry point and assets
views/         Server-rendered UI templates
tests/         Database/business-rule test runner
docs/          Database and deployment documentation
```

## Security

- Passwords use `password_hash()` and `password_verify()`.
- Every state-changing form carries a CSRF token.
- PDO prepared statements prevent SQL injection.
- Output uses `htmlspecialchars()`.
- Controllers verify roles before protected operations.
- Sessions are regenerated at login and expire after inactivity.
- Audit logs never contain passwords or authentication secrets.
