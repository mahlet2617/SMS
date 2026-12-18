# Installation: Ubuntu and XAMPP

## Ubuntu

Requirements: PHP 8.1+, `pdo_mysql`, `mbstring`, `openssl`, MySQL 8, Git.

```bash
cd /home/lv/SMS
chmod +x scripts/serve.sh scripts/install.sh
./scripts/serve.sh
```

For Apache/Nginx, document root must be `public/`, and routes must be rewritten
to `index.php`/`router.php`. Use environment variables or service-manager
configuration for DB credentials; do not commit production passwords.

Back up `sms`, then review/apply migrations explicitly:

```bash
cd /home/lv/SMS
php scripts/migrate.php status
php scripts/migrate.php up
```

## XAMPP

1. Copy or link the project to an appropriate XAMPP workspace.
2. Set Apache document root to `<project>/public`.
3. Enable Apache `mod_rewrite`.
4. Enable PHP PDO MySQL and required extensions in `php.ini`.
5. Create/configure `sms` separately and grant a dedicated application account.
6. Set DB environment variables for Apache/PHP or use authorized local
   development configuration.
7. Run migrations through CLI with the application account and explicit backup.
8. Open `http://localhost/`.

Do not run migrations automatically from a web request.

## Isolated tests

```bash
cd /home/lv/SMS
DB_NAME=sms_isolated_test tests/run_all.sh
```

The test runner refuses DB names other than `sms_*test*` or names containing
`isolated`, and must not be run against `sms`.

## Controlled demo accounts

Demo provisioning is disabled unless explicitly enabled for an isolated
database:

```bash
DB_NAME=sms_isolated_test SMS_DEMO_PROVISION=1 \
  SMS_DEMO_PASSWORD='<controlled-test-password>' \
  php scripts/provision_demo_accounts.php
```

The script refuses databases not named for tests/isolation and does not print
the password or hashes.
