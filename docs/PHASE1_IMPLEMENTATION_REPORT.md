# Phase 1 Implementation Report

## Status

Phase 1 security/RBAC/migration work is implemented in part and documented from
verified changes. Phase 2 academic modules are not included.

## Completed

- Forward-only migration runner and `schema_migrations`.
- Approved role rows for Super Admin, Registrar, Department Head, Instructor,
  and Student, while preserving legacy `admin`, `instructor`, and `student`
  role rows.
- The sole known legacy `admin` account was mapped to `super_admin` in `sms`
  and the isolated baseline copy. Password hash/length was preserved.
- Dot-named Phase 1 permissions and role-permission assignments.
- Central `Authorization` service and permission checks in applicable
  controllers.
- Central login security attempt/history tables and login-attempt tracking.
- Session inactivity expiration and logout invalidation improvements.
- Security response headers in the public entry point.
- Phase 1 plan and security/RBAC/migration/testing documentation.

## Files created

- `app/Core/Authorization.php`
- `app/Core/LoginSecurity.php`
- `database/migrations/20261218_001_phase1_rbac.php`
- `database/migrations/20261218_002_phase1_login_security.php`
- `database/migrations/20261218_003_phase1_existing_feature_permissions.php`
- `scripts/migrate.php`
- `docs/PHASE1_IMPLEMENTATION_PLAN.md`
- `docs/SECURITY_ARCHITECTURE.md`
- `docs/RBAC_PERMISSION_MATRIX.md`
- `docs/DATABASE_MIGRATIONS.md`
- `docs/TESTING_GUIDE.md`

## Database

- Applied migrations 001, 002, and 003 to `sms` and isolated test database
  `sms_phase1_test_20261218`.
- Verified 20 original tables plus `schema_migrations`,
  `login_history`, and `login_attempts`.
- The sole account remains `admin@sms.local`, now assigned `super_admin`.
- Password hash was not changed.

## Verification

- Migration status is applied in both test and original databases.
- PHP syntax checks passed for changed core/controllers and migration files.
- Isolated central authorization checks passed for Super Admin
  `settings.manage` and `audit.view`.
- Login page smoke test returned 200 and rendered CSP/CSRF headers.
- Valid-login smoke test could not be confirmed because the live
  `admin@sms.local` hash did not verify against documented `Admin@123`.
  No password was changed.
- Existing destructive `tests/run.php` was not run against `sms`.
- Migration transaction handling was reviewed and simplified in
  `scripts/migrate.php` to reopen a short history transaction if MySQL DDL
  implicitly commits the active transaction.

## Known limitations

- Department-level object scope and complete role/permission management UI are
  not implemented.
- Central permissions are not yet applied to every protected controller.
- Login credential mismatch must be resolved by an authorized credential
  verification/reset process outside this phase.
- Registrar and Department Head dedicated dashboards/workflows are limited to
  existing application capabilities.
- No Phase 2 modules were implemented.

## Run commands

```bash
cd /home/lv/SMS
./scripts/serve.sh
```

Application URL:
`http://127.0.0.1:8000`

Migration commands:

```bash
cd /home/lv/SMS
php scripts/migrate.php status
php scripts/migrate.php up
```
