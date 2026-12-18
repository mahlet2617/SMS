# PROJECT_AUDIT.md

## Audit scope and constraints

This audit was conducted before implementation phases and did not modify application code or database data. PHP syntax was checked across application, public-entry, and view PHP files. Repository structure and configuration were inventoried. Local MySQL metadata was inspected read-only; `php tests/run.php` was not executed because that runner creates/deletes test records and the audit phase must not alter data.

## 1. Current project structure

```text
app/
  Config/       app configuration
  Controllers/  HTTP request handlers
  Core/         router, session, auth, CSRF, DB, validation, base controller
  Models/       PDO data access/business logic
 database/       schema, initialization, seed
 public/         front controller, assets, Apache/router support
 views/          server-rendered layout/templates/components
 docs/           database, ERD, deployment documentation
 scripts/        installation and development-server scripts
 tests/          database/business-rule test runner
```

Notable root files: `routes.php`, `bootstrap.php`, `README.md`, `DEVELOPMENT_PROGRESS.md`, `.env.example`, `.gitignore`.

## 2. Existing technology stack

- PHP 8 (current environment PHP 8.5.4 CLI), procedural/namespace-mixed MVC-style application.
- PDO MySQL; live environment reported `pdo_mysql` enabled.
- MySQL 8.4 in the audit environment.
- Server-rendered PHP templates and vanilla JavaScript.
- Custom CSS (991 lines) and SVG assets; no Node.js build toolchain detected.
- Custom front controller/router, PSR-like autoloader, sessions, CSRF helper.
- Apache or PHP built-in-server deployment support.

No Composer dependency manifest or package lockfile is present. Dependencies are mostly native PHP/MySQL features and custom code.

## 3. Existing database structure

The checked-in [database/schema.sql](/home/lv/SMS/database/schema.sql) defines:

- RBAC: `roles`, `permissions`, `role_permissions`, `users`
- Account recovery: `password_resets`
- Academic units: `departments`, `students`, `instructors`
- Academic periods/courses: `academic_years`, `semesters`, `courses`, `course_instructors`
- Enrollment/grading: `enrollments`, `grading_rules`, `grades`
- Attendance: `attendance_sessions`, `attendance`
- Operations: `notifications`, `audit_logs`, `system_settings`

The live local `sms` database contained the corresponding main tables. Observed seed state: 3 roles (admin, instructor, student), 10 permissions, 14 role-permission assignments, 5 grading rules, 2 departments, 1 admin user, 2 system settings, and no live academic-year/semester/student/instructor/course/enrollment/attendance/grade records. Exact seed state should be confirmed from an authorized database backup or DBA because local metadata alone cannot establish all intended/production data.

Database characteristics: InnoDB, foreign keys, unique constraints, checks, and several indexes. Potential limitations include inconsistent or missing delete/update policies, little/missing referential coverage for some operational entities, and no migration framework/versioning.

## 4. Existing working features

Based on source and schema inspection:

- Custom routes for login/logout, password change/reset, dashboards, student/instructor/department/course management, enrollments, grades, attendance, notifications, reports, audit, and settings.
- Role-specific dashboards; admin/instructor/student branches.
- Student, instructor, department, and course CRUD-like workflows; course assignment and search.
- Student/instructor/course list/search/pagination behavior in relevant models/views.
- Enrollment creation/cancellation and basic capacity/duplicate rules in a transaction.
- Grade entry with database grading-rule lookup and 0–100 validation.
- Attendance session/record creation and student attendance percentage.
- Printable transcript and department CSV export.
- Notification storage/read status and audit-log records.
- Password hashing/verification, PDO prepared statements, CSRF on state-changing controllers, role checks, session expiration/regeneration.
- Responsive server-rendered UI, reusable components, mobile sidebar, modals/dropdowns/toasts, sorting, and canvas charts.

## 5. Incomplete or partially implemented features

- Password reset is only partially production-ready: it generates and emails (via `mail()`) a link, but delivery configuration, queueing, templates, failure handling, and operational reset-email testing are not demonstrated.
- “Remember me” extends the PHP session cookie while server-side session lifetime remains separate/configuration-dependent.
- Role-permission tables exist, but application authorization primarily checks role names rather than individual permissions.
- Login history is not represented; `users.last_login_at` is updated, but a login-history table/audit is incomplete and failed attempts are audit logged inconsistently.
- Enrollment uses a course-level model rather than explicit section/term registration workflows and approval semantics.
- Attendance is simplified to course/date/student/status and lacks a richer session/authorization/correction workflow.
- Grading is one score per enrollment, not configurable assessments/weights/publication/approval/correction-history workflow.
- GPA, CGPA, academic standing, probation, and graduation eligibility are not represented as dedicated workflows/calculations.
- Reports are limited to department statistics, a transcript, and CSV; PDF/Excel and analytics are absent or incomplete.
- Notification/announcement separation is incomplete.
- Student profile, document/photo upload, academic-history, and deactivation workflows are limited by the current schema/forms.
- No explicit course prerequisite, program/faculty, section/classroom/schedule/conflict, academic calendar, curriculum, or assessment entities.
- Global search, many visible controls, and several UI actions may be presentation-only or not route-backed; every visible control should be verified against a real handler.
- Pagination/sorting/filtering is not uniformly integrated across modules.
- Existing tests mutate and clean database records and appear to require seeded/fresh local database state; test isolation and repeatability need review.

## 6. Missing features

The requested university scope is substantially larger than the current implementation. Major missing/absent areas include:

- Requested roles: Super Admin, Registrar, Department Head, and the project’s existing `admin`, `instructor`, `student` names do not map cleanly unless explicitly documented/migrated.
- Permission-based authorization throughout the application.
- Account activation/deactivation for general users, login history, and complete audit/change history.
- Faculties, programs, program assignment, department head assignment, academic program configuration, and department statistics expansion.
- Academic calendars, curricula, course prerequisites, categorization, and course credit-rule configuration beyond basic fields.
- Sections, teachers assignments, capacity/schedule/classroom entities, and scheduling-conflict prevention.
- Registration deadlines, add/drop/prerequisite/credit rules, approval, and registration history.
- Assessment categories/weights, midterm/final workflows, grade approval/publication/correction history.
- Configurable GPA/CGPA and academic standing rules, warnings/probation/graduation eligibility.
- Student/teacher/registrar portal separation and object-level privacy enforcement.
- Announcements, notification history/read-unread UX, and in-app delivery policies.
- Secure document/photo uploads and upload validation/storage.
- PDF/Excel export and broader analytics.
- System settings and academic configuration coverage beyond two seed settings.

## 7. Security problems and risks

Positive findings:

- Passwords use `password_hash()`/`password_verify()`; DB access uses PDO prepared statements in inspected areas.
- CSRF helper and token use exist for state-changing routes.
- Session cookie configuration includes `HttpOnly`, `Secure` on HTTPS, and `Lax` SameSite.
- Session ID is regenerated on login and session lifetime is checked.
- Output in templates commonly uses `htmlspecialchars()`.

Risks/needs:

- Default DB credentials are in source/config defaults and installer/README; they are development defaults but should never be production defaults and should not be exposed in logs/deployment artifacts.
- Admin seed password and database app password are public in repository scripts/docs and should be rotated; fresh/admin reset needs a secure bootstrap process.
- CSRF coverage should be verified for every POST route and GET-state-changing behavior must remain read-only.
- Object-level authorization is not uniformly demonstrable (for example reports/transcripts and course/student records need strict ownership checks).
- Session inactivity uses `last_activity` as written but idle timeout/central enforcement should be verified; remember-me cookie lifetime should be reconciled with server policy.
- Password reset is not an email-service abstraction and `mail()` may be unavailable/unconfigured; reset tokens are hashed at rest (good), but request enumeration and operational logging need review.
- Login/audit/IP/user-agent/device data is incomplete.
- Secure upload validation is absent for profile/document features.
- Error handling may expose database exceptions? Public DB error page suppresses details, while development/runtime logs and exception handling need review.
- CSRF failures return JSON even for normal form requests; user experience and 419 handling should be consistent.
- Security headers (CSP/HSTS/frame/XSS nosniff/referrer), HTTPS enforcement, rate limiting/brute-force controls, account lockout, and password policy are not established.
- `role_permissions` is seeded but permission checks are not used; role names are trusted from session only and authorization should derive/validate server-side policy.
- SQL/data validation and transaction boundaries need a systematic review for all write paths.
- CSV output, HTML/PDF future exports, and file names need encoding/download hardening.

## 8. Architecture problems

- MVC-style but controller/model boundaries are uneven and many controllers contain validation/workflow logic; a dedicated service/business-rule layer may be useful as complexity grows.
- Custom router has exact static routes only, no route params/middleware/prefixes or central auth/permission middleware.
- Controllers call models directly and role checks are repeated.
- No dependency container, migration system, repository/data-mapper abstraction, configuration validation, or service for mail/files/PDF/Excel.
- No Composer or formal dependency management/test framework; test runner is ad hoc and mutating.
- Session/configuration/security defaults are mixed with code and environment fallback.
- Views are server-rendered and not clearly separated from controller-provided presentation data; layout/global helpers should be inventoried and standardized.
- No API layer/documentation despite an internal web application that could benefit from route/controller contracts.
- Database “init.sql” creates database and sources schema/seed, but can conflict with reruns (schema/seed assumptions) and lacks migration-safe evolution.
- Documentation claims should be synchronized with actual implementation; `DEVELOPMENT_PROGRESS.md` is more optimistic than the requested full university scope.

## 9. Recommended improvements

Prioritized foundations:

1. Preserve data and create a baseline backup; establish database migration/versioning and smoke-test before schema evolution.
2. Confirm and document authoritative roles/permissions and map existing `admin/instructor/student` roles to requested roles or define compatibility aliases.
3. Centralize authentication/authorization middleware, permission checks, object ownership, route protection, and CSRF verification.
4. Harden sessions, password reset, rate limiting, security headers, cookie policy, and secure configuration/secrets handling.
5. Stabilize a test environment and convert tests to isolated transactions/fixtures, with positive and negative authorization cases.
6. Introduce explicit domain boundaries/services for enrollment, grading, attendance, and academic-period rules.
7. Replace incomplete/unsafe schema assumptions with reviewed migrations (program/faculty/prerequisites/sections/assessments required later).
8. Standardize validation, errors, transactions, audit logging, and server-side object ownership checks.
9. Complete or remove decorative/nonfunctional UI controls and verify all forms/buttons/routes.
10. Update documentation only after implementation and test evidence.

## 10. Prioritized implementation roadmap

### Phase 0: Approval and baseline (before changes)
- Create a verified backup and document/restore test procedure.
- Decide role mapping and requested scope; approve any destructive or structural database changes.
- Freeze baseline and make a safe development/staging database copy.

### Phase 1: Security and architecture hardening
- Central route/auth/permission middleware and object-level authorization.
- Session inactivity, secure cookie/header policy, reset/email configuration, brute-force/rate-limit controls.
- Audit/login history, account activation/deactivation, and permission model use.

### Phase 2: Academic foundation
- Migrate and document faculties/departments/programs/academic periods/semesters/calendars/curricula.
- Prerequisites/course categorization/credits and configurable grading policy.
- Sections, course schedules/classrooms/instructor assignments/conflict checks.

### Phase 3: Core academic workflows
- Admissions/student profiles/uploads/records.
- Registration deadlines/add/drop/prerequisite/credit/capacity/duplicate/approval and history.
- Attendance sessions/corrections/reports and assessment/grade workflows.

### Phase 4: Portals and performance
- Strict student/teacher/registrar capabilities and ownership.
- GPA/CGPA/standing/probation/graduation/transcript workflows.

### Phase 5: Operations and reporting
- Announcements/notifications, reports/analytics/PDF/Excel, system settings.

### Phase 6: Testing and documentation
- Automated positive/negative tests, unauthorized-access tests, file-upload tests, database relationship checks.
- Complete requested documentation and GitHub preparation.

## Audit conclusion

The repository is a credible PHP/MySQL foundation with meaningful student, course, enrollment, grade, attendance, notification, audit, and UI functionality. It is not yet a complete real-world university SMS and should not be described as one. The highest-risk gap is authorization and object privacy, followed by incomplete reset/security hardening and the absence of major academic-domain entities/workflows. No application code or database data was changed in this audit.
