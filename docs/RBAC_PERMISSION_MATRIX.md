# Phase 1 RBAC Permission Matrix

Legacy `admin`, `instructor`, and `student` roles remain in the database for
compatibility. The current sole legacy administrator was mapped to
`super_admin` by the migration without changing its password hash.

| Permission / role | Super Admin | Registrar | Department Head | Instructor | Student |
|---|---|---|---|---|---|
| students.view/create/update/deactivate | Yes | Selected create/update/view | View | No | No |
| departments.view/create/update/manage | Yes | No | Selected view/manage | No | No |
| instructors.view/create/update | Yes | No | View | No | No |
| courses.view/create/update/assign_instructor | Yes | View | View/assign | View | View |
| enrollments.view/create/approve/reject/cancel | Yes | Selected | No | View | View/create/cancel |
| grades.view/create/update/approve | Yes | No | No | Selected | View |
| attendance.view/create/update | Yes | No | No | Yes | View |
| reports.view/export | Yes | Yes/export | Yes | Yes | Yes |
| users/roles/permissions/settings/audit | Yes | No | No | No | No |

The matrix is based on implemented controller permission checks. Legacy
role rows may also carry permissions from migrations. Registrar and
Department Head workflows should remain constrained to implemented Phase 1
actions; unsupported Phase 2 academic modules are not represented.
