<?php

declare(strict_types=1);

namespace App\Models;

final class Enrollment extends Model
{
    public function all(): array
    {
        return $this->fetchAll(
            'SELECT e.*,s.student_id,u.name,u.email,c.code,c.name AS course_name,d.name AS department_name
             FROM enrollments e JOIN students s ON s.id=e.student_id JOIN users u ON u.id=s.user_id
             JOIN courses c ON c.id=e.course_id JOIN departments d ON d.id=c.department_id
             ORDER BY e.enrolled_at DESC'
        );
    }

    public function enroll(int $studentId, int $courseId): int
    {
        $this->db->beginTransaction();
        try {
            $student = $this->fetch('SELECT status FROM students WHERE id=:id FOR UPDATE', ['id' => $studentId]);
            $course = $this->fetch('SELECT status,capacity FROM courses WHERE id=:id FOR UPDATE', ['id' => $courseId]);
            if ($student === null || (int) $student['status'] !== 1) {
                throw new \RuntimeException('Inactive or unknown student.');
            }
            if ($course === null || (int) $course['status'] !== 1) {
                throw new \RuntimeException('Inactive or unknown course.');
            }
            $count = $this->fetch('SELECT COUNT(*) AS total FROM enrollments WHERE course_id=:id AND status IN (\'approved\',\'pending\')', ['id' => $courseId]);
            if ((int) $count['total'] >= (int) $course['capacity']) {
                throw new \RuntimeException('Course capacity has been reached.');
            }
            $statement = $this->db->prepare('INSERT INTO enrollments(student_id,course_id,status) VALUES(:student,:course,\'approved\')');
            $statement->execute(['student' => $studentId, 'course' => $courseId]);
            $id = (int) $this->db->lastInsertId();
            $this->db->commit();
            return $id;
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function forStudent(int $studentId): array
    {
        return $this->fetchAll(
            'SELECT e.*,c.code,c.name,c.credit_hours,s.name AS semester_name,ay.name AS academic_year_name FROM enrollments e JOIN courses c ON c.id=e.course_id JOIN semesters s ON s.id=c.semester_id JOIN academic_years ay ON ay.id=s.academic_year_id WHERE e.student_id=:student ORDER BY e.enrolled_at DESC',
            ['student' => $studentId]
        );
    }

    public function forCourse(int $courseId): array
    {
        return $this->fetchAll(
            'SELECT e.*,s.id AS student_pk,s.student_id,u.name,u.email FROM enrollments e JOIN students s ON s.id=e.student_id JOIN users u ON u.id=s.user_id WHERE e.course_id=:course ORDER BY u.name',
            ['course' => $courseId]
        );
    }

    public function cancel(int $id): void
    {
        $statement = $this->db->prepare('UPDATE enrollments SET status=\'cancelled\' WHERE id=:id');
        $statement->execute(['id' => $id]);
    }

    public function belongsToCourse(int $enrollmentId, int $courseId): bool
    {
        $row = $this->fetch('SELECT COUNT(*) AS total FROM enrollments WHERE id=:enrollment AND course_id=:course', [
            'enrollment' => $enrollmentId,
            'course' => $courseId,
        ]);
        return (int) $row['total'] > 0;
    }
}
