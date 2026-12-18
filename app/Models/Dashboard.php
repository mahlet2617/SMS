<?php

declare(strict_types=1);

namespace App\Models;

final class Dashboard extends Model
{
    public function admin(): array
    {
        $queries = [
            'students' => 'SELECT COUNT(*) FROM students',
            'active_students' => 'SELECT COUNT(*) FROM students WHERE status=1',
            'inactive_students' => 'SELECT COUNT(*) FROM students WHERE status=0',
            'instructors' => 'SELECT COUNT(*) FROM instructors',
            'departments' => 'SELECT COUNT(*) FROM departments',
            'courses' => 'SELECT COUNT(*) FROM courses',
            'enrollments' => 'SELECT COUNT(*) FROM enrollments WHERE status IN (\'approved\',\'pending\')',
        ];
        $result = [];
        foreach ($queries as $key => $sql) {
            $result[$key] = (int) $this->db->query($sql)->fetchColumn();
        }
        $result['department_stats'] = $this->fetchAll(
            'SELECT d.name,COUNT(DISTINCT s.id) AS students,COUNT(DISTINCT c.id) AS courses FROM departments d LEFT JOIN students s ON s.department_id=d.id LEFT JOIN courses c ON c.department_id=d.id GROUP BY d.id,d.name'
        );
        $result['recent_activity'] = $this->fetchAll(
            'SELECT action,description,created_at FROM audit_logs ORDER BY created_at DESC LIMIT 8'
        );
        $result['recent_registrations'] = $this->fetchAll(
            'SELECT s.id,s.student_id,u.name,u.email,s.registration_date,d.name AS department_name
             FROM students s JOIN users u ON u.id=s.user_id JOIN departments d ON d.id=s.department_id
             ORDER BY s.created_at DESC LIMIT 6'
        );
        $result['department_options'] = $this->fetchAll('SELECT id,name FROM departments WHERE status=1 ORDER BY name');
        $result['student_distribution'] = $this->fetchAll(
            'SELECT d.name,COUNT(s.id) AS total FROM departments d LEFT JOIN students s ON s.department_id=d.id GROUP BY d.id,d.name ORDER BY total DESC,d.name'
        );
        $result['enrollment_trend'] = $this->enrollmentTrend();
        $result['trends'] = [
            'students' => $this->trendFor('students'),
            'instructors' => $this->trendFor('instructors'),
            'courses' => $this->trendFor('courses'),
            'departments' => $this->trendFor('departments'),
        ];
        return $result;
    }

    private function trendFor(string $table): ?float
    {
        $allowed = ['students','instructors','courses','departments'];
        if (!in_array($table, $allowed, true)) {
            return null;
        }
        $row = $this->fetch(
            "SELECT
                SUM(created_at >= DATE_FORMAT(CURRENT_DATE,'%Y-%m-01')) AS current_count,
                SUM(created_at >= DATE_SUB(DATE_FORMAT(CURRENT_DATE,'%Y-%m-01'),INTERVAL 1 MONTH)
                    AND created_at < DATE_FORMAT(CURRENT_DATE,'%Y-%m-01')) AS previous_count
             FROM {$table}"
        );
        $current = (int) ($row['current_count'] ?? 0);
        $previous = (int) ($row['previous_count'] ?? 0);
        if ($previous === 0) {
            return null;
        }
        return round(($current - $previous) / $previous * 100, 1);
    }

    private function enrollmentTrend(): array
    {
        $rows = $this->fetchAll(
            "SELECT DATE_FORMAT(enrolled_at,'%Y-%m') AS month,COUNT(*) AS total
             FROM enrollments
             WHERE enrolled_at >= DATE_SUB(DATE_FORMAT(CURRENT_DATE,'%Y-%m-01'),INTERVAL 11 MONTH)
             GROUP BY month ORDER BY month"
        );
        $values = [];
        foreach ($rows as $row) {
            $values[$row['month']] = (int) $row['total'];
        }
        $labels = [];
        $totals = [];
        for ($offset = 11; $offset >= 0; --$offset) {
            $month = date('Y-m', strtotime("-{$offset} month"));
            $labels[] = date('M', strtotime("-{$offset} month"));
            $totals[] = $values[$month] ?? 0;
        }
        return ['labels' => $labels, 'values' => $totals];
    }

    public function instructor(int $userId): array
    {
        $instructor = $this->fetch('SELECT id FROM instructors WHERE user_id=:id', ['id' => $userId]);
        if ($instructor === null) {
            return ['courses' => 0, 'students' => 0, 'pending_grades' => 0, 'course_stats' => []];
        }
        $id = (int) $instructor['id'];
        return [
            'courses' => (int) $this->fetch('SELECT COUNT(*) AS total FROM course_instructors WHERE instructor_id=:id', ['id' => $id])['total'],
            'students' => (int) $this->fetch('SELECT COUNT(DISTINCT e.student_id) AS total FROM course_instructors ci JOIN enrollments e ON e.course_id=ci.course_id WHERE ci.instructor_id=:id AND e.status=\'approved\'', ['id' => $id])['total'],
            'pending_grades' => (int) $this->fetch('SELECT COUNT(*) AS total FROM course_instructors ci JOIN enrollments e ON e.course_id=ci.course_id LEFT JOIN grades g ON g.enrollment_id=e.id WHERE ci.instructor_id=:id AND e.status=\'approved\' AND g.id IS NULL', ['id' => $id])['total'],
            'course_stats' => $this->fetchAll(
                'SELECT c.id,c.code,c.name,COUNT(e.id) AS students FROM course_instructors ci JOIN courses c ON c.id=ci.course_id LEFT JOIN enrollments e ON e.course_id=c.id AND e.status=\'approved\' WHERE ci.instructor_id=:id GROUP BY c.id,c.code,c.name',
                ['id' => $id]
            ),
        ];
    }

    public function student(int $userId): array
    {
        $student = $this->fetch('SELECT id FROM students WHERE user_id=:id', ['id' => $userId]);
        if ($student === null) {
            return ['courses' => 0, 'gpa' => 0.0, 'attendance' => 0.0, 'current_semester' => 'Not assigned'];
        }
        $id = (int) $student['id'];
        $courses = (int) $this->fetch('SELECT COUNT(*) AS total FROM enrollments WHERE student_id=:id AND status=\'approved\'', ['id' => $id])['total'];
        $gpa = $this->fetch('SELECT COALESCE(SUM(g.grade_points*c.credit_hours)/NULLIF(SUM(c.credit_hours),0),0) AS gpa FROM enrollments e JOIN courses c ON c.id=e.course_id JOIN grades g ON g.enrollment_id=e.id WHERE e.student_id=:id', ['id' => $id]);
        $attendance = $this->fetch('SELECT COUNT(*) AS total,SUM(status IN (\'present\',\'late\',\'excused\')) AS present FROM attendance WHERE student_id=:id', ['id' => $id]);
        $semester = $this->fetch('SELECT s.name FROM enrollments e JOIN courses c ON c.id=e.course_id JOIN semesters s ON s.id=c.semester_id WHERE e.student_id=:id ORDER BY e.enrolled_at DESC LIMIT 1', ['id' => $id]);
        return [
            'courses' => $courses,
            'gpa' => round((float) $gpa['gpa'], 2),
            'attendance' => (int) $attendance['total'] === 0 ? 0.0 : round((float) $attendance['present'] / (float) $attendance['total'] * 100, 1),
            'current_semester' => $semester['name'] ?? 'Not assigned',
        ];
    }

    public function departmentHead(int $userId): array
    {
        $department = $this->fetch(
            'SELECT id,name FROM departments WHERE head_user_id=:user LIMIT 1',
            ['user' => $userId]
        );
        if ($department === null) {
            return [
                'students' => 0, 'instructors' => 0, 'courses' => 0, 'departments' => 0,
                'trends' => ['students' => null, 'instructors' => null, 'courses' => null, 'departments' => null],
                'enrollment_trend' => ['labels' => [], 'values' => []],
                'student_distribution' => [],
                'recent_registrations' => [],
                'recent_activity' => [],
                'department_options' => [],
            ];
        }
        $departmentId = (int) $department['id'];
        $students = (int) $this->fetch(
            'SELECT COUNT(*) AS total FROM students WHERE department_id=:department',
            ['department' => $departmentId]
        )['total'];
        $instructors = (int) $this->fetch(
            'SELECT COUNT(*) AS total FROM instructors WHERE department_id=:department',
            ['department' => $departmentId]
        )['total'];
        $courses = (int) $this->fetch(
            'SELECT COUNT(*) AS total FROM courses WHERE department_id=:department',
            ['department' => $departmentId]
        )['total'];
        return [
            'students' => $students,
            'instructors' => $instructors,
            'courses' => $courses,
            'departments' => 1,
            'trends' => ['students' => null, 'instructors' => null, 'courses' => null, 'departments' => null],
            'enrollment_trend' => ['labels' => [], 'values' => []],
            'student_distribution' => [['name' => $department['name'], 'total' => $students]],
            'recent_registrations' => $this->fetchAll(
                'SELECT s.id,s.student_id,u.name,u.email,s.registration_date,d.name AS department_name
                 FROM students s JOIN users u ON u.id=s.user_id JOIN departments d ON d.id=s.department_id
                 WHERE s.department_id=:department ORDER BY s.created_at DESC LIMIT 6',
                ['department' => $departmentId]
            ),
            'recent_activity' => [],
            'department_options' => [$department],
        ];
    }
}
