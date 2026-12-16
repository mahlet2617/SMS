# University Student Management System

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

The test runner uses the configured database and verifies duplicate constraints, authentication, enrollment capacity, duplicate enrollment, and grade bounds.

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
