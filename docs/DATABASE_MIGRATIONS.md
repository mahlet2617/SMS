# Database Migrations

## Location

Forward-only PHP migrations are stored in `database/migrations/`. Applied
versions are recorded in `schema_migrations`.

## Safety

Migrations for this phase were designed not to drop databases/tables or
change password hashes. The original `sms` database should be backed up
before production execution.

## Commands

Review pending migrations:

```bash
php scripts/migrate.php status
```

Apply pending migrations:

```bash
php scripts/migrate.php up
```

Use a non-production test database by setting the `DB_NAME` environment
variable:

```bash
DB_NAME=sms_phase1_test php scripts/migrate.php up
```

The web application does not automatically apply migrations.

## Phase 1 migrations

- `20261218_001_phase1_rbac`: approved role rows, dot permissions,
  role-permission assignments, and legacy administrator mapping.
- `20261218_002_phase1_login_security`: login history and login attempt
  tables.
- `20261218_003_phase1_existing_feature_permissions`: permissions needed
  for existing student/Department Head workflows.

MySQL DDL can implicitly commit transactions. The runner applies migrations
sequentially and records versions after completion; partial MySQL DDL should
be inspected before rerunning.
