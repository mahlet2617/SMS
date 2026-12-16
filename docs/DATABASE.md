# Database documentation

## Initialization

Run `database/init.sql` with a MySQL administrative account. It creates the `sms` database, schema, and seed records.

The application account requires `SELECT`, `INSERT`, `UPDATE`, `DELETE`, and `EXECUTE` privileges on `sms`. The schema uses InnoDB transactions and foreign keys.

## Constraints and indexes

- `users.email`, `students.student_id`, `departments.code`, and `courses.code` are unique.
- `enrollments(student_id, course_id)` prevents duplicate enrollment.
- `attendance(session_id, student_id)` prevents duplicate attendance.
- `grades.enrollment_id` is unique.
- Capacity is enforced in a transaction using row locks.
- Foreign keys enforce referential integrity.
- Indexes support enrollment, notification, and audit-log queries.

## Seed data

The seed script creates the three roles, permissions, the default administrator, two departments, an academic year, a semester, grading rules, and system settings.

## Backup

```bash
mysqldump -u sms_app -p sms > sms-backup.sql
```
