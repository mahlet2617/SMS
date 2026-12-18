# Phase 0 Implementation Baseline

Captured on 2026-12-18 for the approved Phase 0 only. This document is an
inventory and restore record, not an implementation plan. No application
source or the original `sms` database was changed while this baseline was
captured.

## Project and database identity

- Project root: `/home/lv/SMS`
- Database name: `sms`
- Database host/port: `127.0.0.1:3306` (from the application defaults)
- Configuration source: `app/Config/config.php`; DB environment variables
  override the defaults.
- No `DB_*` variables were set in the audit shell.
- `.env.example` documents the variable names. Passwords and credentials are
  intentionally omitted from this document.
- The repository is not initialized with a Composer dependency manifest.
- Git working tree at capture: `PROJECT_AUDIT.md` was untracked; no application
  source modifications were made during Phase 0.

## Runtime

- PHP CLI: 8.5.4
- MySQL client: 8.4.13
- MySQL server: 8.4.13
- Required/enabled relevant CLI extensions: `PDO`, `pdo_mysql`, `mysqli`,
  `mysqlnd`, `mbstring`, `openssl`, `session`, `json`
- README requirements: Ubuntu, PHP 8.1+, `pdo_mysql`, `mbstring`, `openssl`,
  MySQL 8, Git.

All application, public-entry, and view PHP files passed `php -l` during the
pre-Phase-0 audit. `php tests/run.php` was not executed during Phase 0 because
it creates and deletes database records.

## Backups and restore verification

Primary backup directory:
`/home/lv/SMS-phase0-backups/20261218T151912Z`

- Project archive:
  `/home/lv/SMS-phase0-backups/20261218T151912Z/SMS-project-files.tar.gz`
- Logical database dump:
  `/home/lv/SMS-phase0-backups/20261218T151912Z/sms-database.sql`
- Both files were verified as present and non-empty.
- A second project archive containing this baseline document was also created
  in the backup directory after this document was added.
- The database dump was restored into the isolated database
  `sms_phase0_restore_20261218`; it was not restored over `sms`.
- Restored table count: 20.
- Restored original-schema column comparison: zero diff lines.
- Original and restored exact record counts matched for every table.
- The restore test database must remain isolated and is not the application
  database.

## Database inventory

The original `sms` database contains 20 tables. Exact record counts at capture:

| Table | Records |
|---|---:|
| `academic_years` | 1 |
| `attendance` | 0 |
| `attendance_sessions` | 0 |
| `audit_logs` | 15 |
| `course_instructors` | 0 |
| `courses` | 0 |
| `departments` | 2 |
| `enrollments` | 0 |
| `grades` | 0 |
| `grading_rules` | 5 |
| `instructors` | 0 |
| `notifications` | 0 |
| `password_resets` | 0 |
| `permissions` | 10 |
| `role_permissions` | 14 |
| `roles` | 3 |
| `semesters` | 1 |
| `students` | 0 |
| `system_settings` | 2 |
| `users` | 1 |

### Tables and columns

Types below are summarized from `information_schema.COLUMNS`; `UK`/`PK`
indicate unique/primary column-key metadata and are not a substitute for the
index inventory below.

- `academic_years`: `id` int unsigned PK AI, `name` varchar(32) UK,
  `start_date` date, `end_date` date, `status` tinyint(1) default 1.
- `attendance`: `id` bigint unsigned PK AI, `session_id` bigint unsigned,
  `student_id` int unsigned, `status` enum(present/absent/late/excused),
  `notes` varchar(255) nullable, `updated_by` int unsigned,
  `updated_at` datetime ON UPDATE.
- `attendance_sessions`: `id` bigint unsigned PK AI, `course_id` int unsigned,
  `session_date` date, `topic` varchar(160) nullable, `created_by` int
  unsigned, `created_at` datetime.
- `audit_logs`: `id` bigint unsigned PK AI, `user_id` int unsigned nullable,
  `action` varchar(64), `description` text, `ip_address` varchar(45) nullable,
  `created_at` datetime.
- `course_instructors`: `course_id` int unsigned PK/FK,
  `instructor_id` int unsigned PK/FK, `assigned_at` datetime.
- `courses`: `id` int unsigned PK AI, `department_id` int unsigned,
  `semester_id` int unsigned, `code` varchar(32) UK, `name` varchar(160),
  `credit_hours` tinyint unsigned, `capacity` int unsigned default 40,
  `description` text nullable, `status` tinyint(1) default 1,
  `created_at`/`updated_at` datetime.
- `departments`: `id` int unsigned PK AI, `name` varchar(120),
  `code` varchar(20) UK, `description` text nullable,
  `head_user_id` int unsigned nullable, `status` tinyint(1) default 1,
  `created_at`/`updated_at` datetime.
- `enrollments`: `id` bigint unsigned PK AI, `student_id` int unsigned,
  `course_id` int unsigned,
  `status` enum(pending/approved/rejected/cancelled) default approved,
  `enrolled_at`/`updated_at` datetime.
- `grades`: `id` bigint unsigned PK AI, `enrollment_id` bigint unsigned UK,
  `score` decimal(5,2), `letter_grade` varchar(3),
  `grade_points` decimal(3,2), `entered_by` int unsigned,
  `updated_at` datetime.
- `grading_rules`: `id` int unsigned PK AI, `name` varchar(64),
  `min_score`/`max_score` decimal(5,2), `letter` varchar(3) UK,
  `grade_points` decimal(3,2), `status` tinyint(1) default 1.
- `instructors`: `id` int unsigned PK AI, `user_id` int unsigned UK,
  `department_id` int unsigned, `employee_id` varchar(32) UK,
  `phone` varchar(32) nullable, `status` tinyint(1) default 1,
  `created_at`/`updated_at` datetime.
- `notifications`: `id` bigint unsigned PK AI, `user_id` int unsigned,
  `title` varchar(160), `message` text, `type` varchar(32) default info,
  `is_read` tinyint(1) default 0, `created_at` datetime.
- `password_resets`: `id` bigint unsigned PK AI, `user_id` int unsigned,
  `token_hash` char(64) UK, `expires_at` datetime, `used_at` datetime nullable,
  `created_at` datetime.
- `permissions`: `id` int unsigned PK AI, `name` varchar(64) UK,
  `description` varchar(255).
- `role_permissions`: `role_id` int unsigned PK/FK,
  `permission_id` int unsigned PK/FK.
- `roles`: `id` int unsigned PK AI, `name` varchar(32) UK,
  `description` varchar(255).
- `semesters`: `id` int unsigned PK AI, `academic_year_id` int unsigned,
  `name` varchar(32), `start_date`/`end_date` date,
  `status` tinyint(1) default 1.
- `students`: `id` int unsigned PK AI, `user_id` int unsigned UK,
  `department_id` int unsigned, `student_id` varchar(32) UK,
  `phone` varchar(32) nullable, `study_year` tinyint unsigned,
  `registration_date` date, `status` tinyint(1) default 1,
  `created_at`/`updated_at` datetime.
- `system_settings`: `setting_key` varchar(64) PK,
  `setting_value` text, `updated_at` datetime.
- `users`: `id` int unsigned PK AI, `role_id` int unsigned,
  `name` varchar(120), `email` varchar(190) UK, `password_hash` varchar(255),
  `status` tinyint(1) default 1, `last_login_at` datetime nullable,
  `created_at`/`updated_at` datetime.

### Indexes

- `academic_years`: PRIMARY(id), UNIQUE(name)
- `attendance`: PRIMARY(id), UNIQUE(session_id,student_id),
  indexes student_id, updated_by
- `attendance_sessions`: PRIMARY(id), UNIQUE(course_id,session_date),
  indexes course_id, created_by
- `audit_logs`: PRIMARY(id), index(user_id), index(action,created_at)
- `course_instructors`: PRIMARY(course_id,instructor_id),
  index(instructor_id)
- `courses`: PRIMARY(id), UNIQUE(code), indexes department_id, semester_id
- `departments`: PRIMARY(id), UNIQUE(code), index(head_user_id)
- `enrollments`: PRIMARY(id), UNIQUE(student_id,course_id),
  index(course_id,status)
- `grades`: PRIMARY(id), UNIQUE(enrollment_id), index(entered_by)
- `grading_rules`: PRIMARY(id), UNIQUE(letter)
- `instructors`: PRIMARY(id), UNIQUE(user_id), UNIQUE(employee_id),
  index(department_id)
- `notifications`: PRIMARY(id), index(user_id,is_read,created_at)
- `password_resets`: PRIMARY(id), UNIQUE(token_hash), index(user_id),
  index(expires_at)
- `permissions`: PRIMARY(id), UNIQUE(name)
- `role_permissions`: PRIMARY(role_id,permission_id), index(permission_id)
- `roles`: PRIMARY(id), UNIQUE(name)
- `semesters`: PRIMARY(id), UNIQUE(academic_year_id,name),
  index(academic_year_id)
- `students`: PRIMARY(id), UNIQUE(user_id), UNIQUE(student_id),
  index(department_id)
- `system_settings`: PRIMARY(setting_key)
- `users`: PRIMARY(id), UNIQUE(email), index(role_id)

### Foreign keys

- `attendance.session_id` -> `attendance_sessions.id`;
  `attendance.student_id` -> `students.id`;
  `attendance.updated_by` -> `users.id`
- `attendance_sessions.course_id` -> `courses.id`;
  `attendance_sessions.created_by` -> `users.id`
- `audit_logs.user_id` -> `users.id`
- `course_instructors.course_id` -> `courses.id`;
  `course_instructors.instructor_id` -> `instructors.id`
- `courses.department_id` -> `departments.id`;
  `courses.semester_id` -> `semesters.id`
- `departments.head_user_id` -> `users.id`
- `enrollments.student_id` -> `students.id`;
  `enrollments.course_id` -> `courses.id`
- `grades.enrollment_id` -> `enrollments.id`;
  `grades.entered_by` -> `users.id`
- `instructors.user_id` -> `users.id`;
  `instructors.department_id` -> `departments.id`
- `notifications.user_id` -> `users.id`
- `password_resets.user_id` -> `users.id`
- `role_permissions.role_id` -> `roles.id`;
  `role_permissions.permission_id` -> `permissions.id`
- `semesters.academic_year_id` -> `academic_years.id`
- `students.user_id` -> `users.id`;
  `students.department_id` -> `departments.id`
- `users.role_id` -> `roles.id`

## Existing application baseline

### Routes

`GET /`, `GET /login`, `POST /login`, `GET /password/forgot`,
`POST /password/forgot`, `GET /password/reset`, `POST /password/reset`,
`POST /logout`, `GET /dashboard`, `GET /password`, `POST /password`,
`GET /students`, `GET /students/create`, `GET /students/edit`,
`POST /students`, `POST /students/update`, `POST /students/deactivate`,
`GET /departments`, `GET /departments/create`, `GET /departments/edit`,
`POST /departments`, `POST /departments/update`,
`POST /departments/deactivate`, `GET /instructors`,
`GET /instructors/create`, `GET /instructors/edit`, `POST /instructors`,
`POST /instructors/update`, `GET /courses`, `GET /courses/create`,
`GET /courses/edit`, `POST /courses`, `POST /courses/update`,
`POST /courses/deactivate`, `POST /enrollments`, `GET /enrollments`,
`POST /enrollments/cancel`, `GET /grades`, `POST /grades`,
`GET /attendance`, `POST /attendance`, `GET /notifications`,
`POST /notifications/read`, `GET /reports`, `GET /reports/transcript`,
`GET /reports/export`, `GET /audit`, `GET /settings`, `POST /settings`.

### Controllers

- `AttendanceController`, `AuditController`, `AuthController`,
  `CourseController`, `DashboardController`, `DepartmentController`,
  `EnrollmentController`, `GradeController`, `InstructorController`,
  `NotificationController`, `PasswordController`, `ReportController`,
  `SettingsController`, `StudentController`.

### Models

- `Academic`, `Attendance`, `Audit`, `Course`, `Dashboard`, `Department`,
  `Enrollment`, `Grade`, `Instructor`, `Notification`, `PasswordReset`,
  `Setting`, `Student`, `User`.

### Views

Layouts/components, authentication/password views, dashboards,
students, departments, instructors, courses, enrollments, grades,
attendance, notifications, reports/transcript, audit, settings, and error
pages are present.

### Available feature summary

- Login/logout and role-specific dashboards.
- Password change and reset-link workflow.
- Student, department, instructor, and course CRUD-like workflows.
- Course-instructor assignment and course search/filtering.
- Enrollment create/cancel with duplicate/capacity-oriented checks.
- Grade entry and configurable grading-rule lookup.
- Attendance session/record entry and percentage calculation.
- Notifications/read status, audit log, settings, department report, CSV
  export, and printable transcript.
- Server-rendered responsive UI with shared components and vanilla JavaScript.

## Problems discovered during Phase 0

- No environment `DB_*` variables were set in the audit shell; the application
  falls back to source/config defaults.
- The project backup and database dump should be stored securely and off-host
  according to operational policy.
- Restore verification used an isolated database and matched 20 tables,
  columns, and record counts. A separate application-level/constraint restore
  test can be performed by an authorized DBA later.
- The restore test database is separate from `sms`; no original database
  objects or records were changed by restore validation.
- The test runner is mutating and was not run in Phase 0.
- Role names in the existing implementation are `admin`, `instructor`, and
  `student`; mapping to the approved five-role structure is deferred to a
  later approved phase.
- Application authorization is primarily role-name-based, while the database
  has RBAC permission tables.
- No migration framework or migration history was found.

## Original-data/change confirmation

The original `sms` database was queried read-only for this baseline and used
only as the source of a logical dump. The isolated restore database was created
and restored separately. No `DROP`, `CREATE TABLE`, `ALTER`, `INSERT`,
`UPDATE`, or `DELETE` statement was executed against `sms` during Phase 0.
