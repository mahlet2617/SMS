# Feature Inventory

This inventory distinguishes implemented and remaining work. It must not be
used to claim unimplemented features.

## Implemented

- PHP/PDO/MySQL MVC foundation, custom router, server-rendered responsive UI.
- Login/logout, password change/reset workflow, CSRF, sessions, password
  hashing, login attempt/history tables, security headers.
- Legacy and approved roles; central role/permission authorization service.
- Super Admin role/permission and account-role management UI.
- Student, instructor, department, course, enrollment, grade, attendance,
  notification, audit, settings, and report baseline modules.
- Academic foundation migrations and `/academic` management for faculties,
  programs, sections, announcements; course prerequisites add/remove with
  cycle prevention.
- Classroom and schedule create/update/delete with section/classroom conflict
  checks.
- Assessments, assessment scores, weighted final-grade publication, and
  editable existing `grading_rules`.
- GPA/CGPA/standing/graduation eligibility calculation from graded courses.
- `/academic-results`, `/rbac`, `/announcements`, CSV/Excel-compatible and
  simple PDF transcript exports.
- Department Head department scope for department list/edit/update.
- Registrar and Department Head dashboard routing.
- Isolated migration and test scripts.
- Account status/suspension controls, account-status history, grade
  approval/published fields, correction requests, correction approval, and
  prior-grade history.
- `/analytics` department and attendance analytics.
- Real XLSX (OOXML ZIP/XML) department export route.
- Controlled demo-account provisioning script restricted to isolated databases.

## Partially implemented / requiring acceptance

- Department/object scope: Department Head department scope exists, but
  every student/instructor/course object action is not exhaustively scoped.
- Grade publication exists, but dedicated approval/status/correction history
  workflow is incomplete.
- Grade scales table exists but existing application GPA uses `grading_rules`.
- Five-role portals exist in varying depth; Registrar and Department Head
  depend on existing role dashboards and not dedicated full workflow portals.
- PDF export is a minimal self-generated PDF, not a full report/PDF engine.
- Excel export is tab-delimited spreadsheet-compatible output, not XLSX.
- Demo credentials are not safely provisioned by this implementation because
  live seed credentials do not match the live hash found in prior audit.
- Screenshots require an authenticated running environment and are not
  generated as source artifacts.

## Not safely claimable without more work

- Complete object-level authorization for every module.
- Complete role/account lifecycle and permission-management safeguards.
- Advanced report breadth and authenticated screenshots remain.
- Complete academic program/prerequisite enrollment enforcement.
- Full PDF/XLSX report suite and browser-access test suite.
- Comprehensive browser and unauthorized-access test suite.
