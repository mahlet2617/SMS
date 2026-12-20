# Passkey Pre-Implementation Baseline

Captured: 2026-12-18

## Protection status

- Dedicated Git branch: `passkey-auth`
- Project backup: see `/home/lv/SMS-passkey-protection/*/SMS-project-files.tar.gz`
- Database dump: see `/home/lv/SMS-passkey-protection/*/sms-database.sql`
- Database dump restored successfully to isolated `sms_passkey_restore_20261218`.
- Existing test suite on the isolated restore: 6/6 passed.
- No application source or live `sms` database was changed for this baseline.

## Existing technology and architecture

- PHP 8.5 CLI/custom MVC-style application; PDO/MySQL; custom router/controllers/models/views.
- Password authentication, password reset/change, CSRF, sessions, RBAC, audit/login history.
- Existing roles observed in `sms`: `super_admin`, `registrar`, `department_head`, `instructor`, `student`, plus legacy `admin` (see live inventory).
- No Passkey/WebAuthn implementation or credentials table was assumed to exist; this baseline must be updated after source inspection.

## Route baseline

Existing routes include login, logout, password recovery/change, dashboards,
students, departments, instructors, courses, enrollments, grades, attendance,
notifications, reports/exports, audit, settings, academic foundation,
assessments, academic results, RBAC, announcements, grade workflow, and analytics.
The exact route list is in `routes.php` and must be preserved.

## Authentication baseline

- Login POST: `/login`
- Logout POST: `/logout`
- Passwords verified with `password_verify()` and stored with `password_hash()` in existing flows.
- Session ID regenerated after password login.
- Session cookie, inactivity, CSRF, login attempt, and login-history mechanisms exist.
- Passkey support must be additive and must not replace or weaken password login.

## Database baseline

- Isolated restore contains 38 tables and successfully ran 6 existing tests.
- Live `sms` at baseline included 38 listed tables and known data relationships.
- Existing users/IDs/roles were not changed during baseline creation.

## Existing features baseline

- Student, department, instructor, course, enrollment, grade, and attendance modules.
- Academic foundation, prerequisites, classrooms/schedules, assessments, academic results, announcements, RBAC, grade workflow, reports/exports, and analytics.
- Dashboards and role-specific navigation exist; exact behavior must be regression-tested.

## Before Passkey changes

- Existing tests: 6/6 passed on isolated restore copy.
- Live login/logout and role dashboards should be smoke-tested in an authorized
  development environment before source changes.
- No live database migration should be run until a reviewed reversible migration
  is tested on an isolated copy.

## Passkey implementation baseline status

- Dedicated branch `passkey-auth` created; existing project changes were clean
  at branch creation and no user changes were discarded.
- Project archive and `sms` logical dump created under
  `/home/lv/SMS-passkey-protection/` and verified non-empty.
- Dump restored to isolated databases and existing 6-test suite passed.
- Migration `20261218_009_webauthn_credentials` was tested on isolated restore
  copies and applied to `sms` only after backup and isolated validation.
- Password login/logout remains implemented and is additive to Passkey login.
