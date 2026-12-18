# Phase 1 Testing Guide

## Isolation rule

Do not run destructive or mutating tests against `sms`. Restore a backup or
create a separate database and set `DB_NAME` before running tests.

## Migration smoke test

```bash
sudo mysql -e "CREATE DATABASE sms_phase1_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
# Restore an approved baseline dump into sms_phase1_test, then:
DB_NAME=sms_phase1_test php scripts/migrate.php up
DB_NAME=sms_phase1_test php scripts/migrate.php status
```

Grant the application account access to the test database as appropriate.

## Syntax

```bash
find app public views database/migrations scripts -name '*.php' -print0 |
  xargs -0 -n1 php -l
```

## Authorization smoke test

The central authorization service can be checked against the isolated
database with a small CLI script that sets `$_SESSION['user_id']` and calls
`Authorization::hasPermission()`.

## Existing test runner

`tests/run.php` creates and deletes test records and must not run against
`sms`. It should be pointed/configured only at an isolated test database.
No reset or destructive test is authorized over the original database.

## HTTP smoke test

Start the PHP server and verify login page headers, CSRF rendering, login
redirect behavior, protected-route denial, and logout. Live seed credentials
must be verified; do not reset or expose them as part of testing.
