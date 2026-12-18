# Phase 1 Implementation Plan

This plan is limited to the requested Phase 1 scope. It does not implement
future academic modules.

## 1. Scope and safety findings

- Preserve the existing `sms` database, tables, records, passwords, and
  application structure.
- Existing roles are `admin`, `instructor`, and `student`.
- Approved primary roles are Super Admin, Registrar, Department Head,
  Instructor, and Student.
- The existing sole account is the `admin` account. A safe baseline mapping
  is to add the five approved role names while preserving existing roles and
  map only the current `admin` role/user to Super Admin. Existing `instructor`
  and `student` roles remain compatibility aliases unless a reviewed migration
  explicitly maps known accounts. No account passwords or password hashes are
  changed.
- Existing `admin` can remain a compatibility alias or be mapped to
  `super_admin` only after application aliases are verified. Recommended
  implementation: keep legacy role rows and existing role IDs, add approved
  role rows, and update only the known `admin` account to `super_admin` plus
  compatibility mapping. This must be verified against isolated test data
  before the original database is changed.
- Department Head scope requires existing department/instructor relationships.
  Department head assignment is represented by `departments.head_user_id`
  and will be used for department scope once authorization is implemented.

## 2. Centralized authentication

- Add an application authentication/authorization service rather than
  controller-specific role rules.
- Make protected-route checks consistent.
- Preserve password_hash/password_verify.
- Harden session cookie configuration, regeneration, inactivity expiration,
  and logout invalidation.
- Add login failure tracking/rate limiting to a migration-created table.
- Improve login audit and password-related audit events.

## 3. RBAC

- Use existing `roles`, `permissions`, and `role_permissions`.
- Add approved role names and dot-named permissions only for implemented
  meaningful actions.
- Add centralized permission checks and default deny.
- Keep legacy role compatibility during rollout.
- Adapt menus to effective permissions and keep backend enforcement.
- Implement role/permission management only to the extent that meaningful
  Phase 1 administrative workflows exist; avoid placeholders.

## 4. Object scope

- Student transcript/profile/attendance/grade routes are scoped to the
  signed-in student.
- Instructor grade/attendance/course routes remain restricted to assigned
  courses.
- Department Head routes are restricted to assigned `departments.head_user_id`
  scope.
- Sensitive writes validate the submitted record belongs to the authorized
  scope.

## 5. Security hardening

- Verify CSRF on all POST routes.
- Add central POST/method handling as needed without removing routes.
- Add security headers compatible with existing CSS/JS and external assets.
- Reject invalid sort/filter values.
- Improve generic/technical error separation.
- Add server-side login attempt tracking/rate limiting.
- Do not log secrets or reset tokens.

## 6. Migration infrastructure

- Add `database/migrations/` and a command-line migration runner.
- Add `schema_migrations` to record applied migrations.
- Add login history/rate-limit/audit support only if current tables cannot
  safely represent the requirement.
- Migrations are forward-only reviewed SQL/PHP, transactional where
  supported, duplicate-safe, and never destructive.
- No migration automatically runs in web requests.

## 7. Testing

- Inspect and adapt the mutating test runner.
- Run destructive tests only against an isolated test database.
- Add service/RBAC/route tests if infrastructure supports them.
- Run PHP lint and existing smoke/regression tests.

## 8. Documentation

- Create or update requested Phase 1 implementation/security/RBAC/migration/
  testing documents only from verified implementation and test results.

## 9. Implementation sequence

1. Add migration runner and isolated baseline/mapping migration.
2. Centralize auth/session and authorization services.
3. Apply role/permission checks to controllers.
4. Add object/department scope checks.
5. Add login history/rate-limit/audit improvements.
6. Harden security headers, cookies, errors, and CSRF.
7. Update menus/frontend feedback.
8. Add isolated tests and run regressions.
9. Generate final Phase 1 report and stop.
