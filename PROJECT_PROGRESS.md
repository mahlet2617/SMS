# PROJECT_PROGRESS.md

Last updated: 2026-12-18

## Purpose

Checkpoint for autonomous SMS development. This file must be inspected before
continuing work in any future session.

## Completed

- Project Phase 0 baseline and backup procedure documented.
- Existing MVC/PHP/MySQL application preserved.
- Phase 1 partial RBAC/security implementation and migration runner.
- Migration runner status/applied behavior verified in isolated databases.
- 6 existing database/business tests pass in an isolated test database.
- Added central authorization/login-security services.
- Applied Phase 1 migrations to the configured databases during prior work.
- Added and isolated-tested academic foundation migrations:
  faculties, programs, course prerequisites, sections, section instructors,
  classrooms, schedules, assessments, assessment grades, grade scales,
  academic results, and announcements.
- Applied 20261218_004 and 005 to `sms` after isolated restore validation.
- Added academic foundation permission migration 006.
- Integrated `/academic` route, controller, model, and server-rendered view for
  faculties, programs, sections, and announcements.
- Sidebar includes Academic for Super Admin, Registrar, and Department Head.
- Fresh isolated database migration + 6 existing tests passed.
- Added assessment definitions and score-entry MVC integration:
  `/assessments`, [Assessment.php](/home/lv/SMS/app/Models/Assessment.php),
  [AssessmentController.php](/home/lv/SMS/app/Controllers/AssessmentController.php),
  and [assessments/index.php](/home/lv/SMS/views/assessments/index.php).
- Added instructor assigned-course checks to assessment routes.
- Assessment slice syntax checks and isolated 6-test regression passed.
- Implemented course prerequisite add/remove CRUD in `/academic`.
- Implemented classroom create/list and section schedule create/list in
  `/academic`, including overlap checks for a section and for classroom usage.
- Prerequisite, classroom, and schedule MVC changes passed PHP syntax/diff
  checks; 6 existing isolated tests passed.
- Added `/academic-results` GPA/CGPA, academic standing, and graduation
  eligibility calculation/publication integration.
- `AcademicResults` calculates from graded enrollments, upserts
  `academic_results`, and reads configurable graduation thresholds from
  `system_settings` (with safe defaults).
- Academic results syntax/diff checks and isolated 6-test regression passed.
- Added Super Admin `/rbac` role-assignment and permission-grant/revoke UI,
  controller, routes, audit logging, CSRF, and backend permission gates.
- RBAC integration syntax/diff checks passed.
- Added `/rbac` Super Admin role-assignment and permission-grant/revoke management.
- Added Excel-compatible department export and server-generated simple PDF transcript export.
- Added configurable `graduation_min_credits` and `graduation_min_gpa`
  system settings migration 007.
- Full-project PHP syntax checks passed after these slices.
- Fresh baseline restore executed migrations 001–007 and 6 existing isolated
  tests passed in `sms_full_test_20261218`.
- Completed Department Head department scope for department index/edit/update;
  create/deactivate remain Super Admin-only.
- Added published `/announcements` portal with sidebar entries.
- Department scope and announcement syntax/diff checks passed.
- Added Registrar and Department Head dashboard routing; Department Head uses
  department-scoped Dashboard model data.
- Admin dashboard quick actions are hidden for Department Head.
- Added isolated RBAC smoke test; passed.
- Department/object-scope and announcement implementation syntax/diff checks passed.
- Added weighted assessment final-grade publication:
  active assessment weights must total 100%;
  every enrolled student must have every assessment score;
  weighted normalized score is published through configurable `grading_rules`.
- Added configurable grading-rule edit UI and server validation.
- [assessment publication test](/home/lv/SMS/tests/assessment_publication.php)
  passed in isolated database (40% 80 + 60% 90 = 86).
- Added account/grade governance migration 008 and isolated test database.
- Added account status/suspension controls to `/rbac`, account-status history,
  grade approval/published fields, grade history, and correction requests.
- Added grade correction approval workflow `/grade-workflow`.
- Added `/analytics`, advanced department/attendance analytics, and real
  XLSX (ZIP/XML) export route.
- Added controlled isolated demo-account provisioning script.
- Grade governance isolated test passed; corrected grade history preserved.
- Completed prerequisites/schedules/crud checkpoint:
  - prerequisite add/remove and circular-dependency prevention;
  - classroom create/update/delete;
  - schedule create/update/delete;
  - section and classroom overlap validation;
  - `/academic` UI edit/delete actions;
  - isolated [academic foundation test](/home/lv/SMS/tests/academic_foundation.php) passed.
- Added comprehensive isolated test runner [tests/run_all.sh](/home/lv/SMS/tests/run_all.sh);
  existing, academic foundation, assessment publication, and RBAC suites passed.
- Added [feature inventory](/home/lv/SMS/docs/FEATURE_INVENTORY.md) and
  [Ubuntu/XAMPP installation guide](/home/lv/SMS/docs/INSTALLATION_XAMPP_UBUNTU.md).
- Updated README status and isolated-test/credential limitations.

## In progress

- Application integration of academic foundation modules.
- Permission coverage and role-management workflows.
- Portal/report/assessment integrations.

## Remaining

- Complete role and permission UI and policy coverage (basic management UI and
  account status controls integrated; lifecycle safeguards remain).
- Department/object scope enforcement.
- Schedules/prerequisites/classroom CRUD integrated; edit/delete and conflict validation added; further authorization and UI polish remain.
- Assessment entry and weighted final-grade publication integrated;
 grade approval/status workflow and grade-scale UI remain.
- Academic standing/transcript/graduation workflows.
- Expanded portals, announcements, reports, and exports (CSV, Excel-compatible,
  and simple PDF transcript exports integrated).
- Isolated comprehensive tests and final documentation.

## Modified/created areas

See git status and the repository diff; Phase 1 files and docs are already
present. Academic migrations and controllers/models will be recorded here
as they are completed.

## Exact next step

Exact next step: remaining strict object-level authorization across every
protected module, complete role/account lifecycle safeguards and
grade-approval/correction workflow, advanced report suite, screenshot capture
in an authenticated environment, demo credential provisioning only through an
authorized secure process, and final README/feature inventory reconciliation.
