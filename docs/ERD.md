# Entity Relationship Diagram

```mermaid
erDiagram
    ROLES ||--o{ USERS : assigns
    USERS ||--o| STUDENTS : has
    USERS ||--o| INSTRUCTORS : has
    DEPARTMENTS ||--o{ STUDENTS : contains
    DEPARTMENTS ||--o{ INSTRUCTORS : contains
    DEPARTMENTS ||--o{ COURSES : offers
    ACADEMIC_YEARS ||--o{ SEMESTERS : contains
    SEMESTERS ||--o{ COURSES : schedules
    COURSES ||--o{ COURSE_INSTRUCTORS : assigned
    INSTRUCTORS ||--o{ COURSE_INSTRUCTORS : teaches
    STUDENTS ||--o{ ENROLLMENTS : registers
    COURSES ||--o{ ENROLLMENTS : receives
    ENROLLMENTS ||--o| GRADES : receives
    COURSES ||--o{ ATTENDANCE_SESSIONS : has
    ATTENDANCE_SESSIONS ||--o{ ATTENDANCE : records
    STUDENTS ||--o{ ATTENDANCE : has
    USERS ||--o{ NOTIFICATIONS : receives
    USERS ||--o{ AUDIT_LOGS : performs
    USERS ||--o{ PASSWORD_RESETS : requests
```

## Key relationships

- A user has exactly one role.
- A student or instructor record belongs to one user and one department.
- A course belongs to one department and one semester.
- An enrollment is unique for each student/course pair.
- A grade belongs to exactly one enrollment.
- Attendance is unique for each session/student pair.
- Course-instructor assignments support multiple instructors per course.
