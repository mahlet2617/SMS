<?php

declare(strict_types=1);

namespace App\Models;

final class Attendance extends Model
{
    public function record(int $courseId, string $date, int $studentId, string $status, int $userId): void
    {
        if (!in_array($status, ['present','absent','late','excused'], true)) {
            throw new \InvalidArgumentException('Invalid attendance status.');
        }
        $this->db->beginTransaction();
        try {
            $enrollment = $this->fetch(
                'SELECT COUNT(*) AS total FROM enrollments WHERE course_id=:course AND student_id=:student AND status=\'approved\'',
                ['course' => $courseId, 'student' => $studentId]
            );
            if ((int) $enrollment['total'] === 0) {
                throw new \RuntimeException('Student is not enrolled in this course.');
            }
            $session = $this->fetch('SELECT id FROM attendance_sessions WHERE course_id=:course AND session_date=:date', ['course' => $courseId, 'date' => $date]);
            if ($session === null) {
                $statement = $this->db->prepare('INSERT INTO attendance_sessions(course_id,session_date,created_by) VALUES(:course,:date,:user)');
                $statement->execute(['course' => $courseId, 'date' => $date, 'user' => $userId]);
                $sessionId = (int) $this->db->lastInsertId();
            } else {
                $sessionId = (int) $session['id'];
            }
            $statement = $this->db->prepare(
                'INSERT INTO attendance(session_id,student_id,status,updated_by) VALUES(:session,:student,:status,:user)
                 ON DUPLICATE KEY UPDATE status=VALUES(status),updated_by=VALUES(updated_by)'
            );
            $statement->execute(['session' => $sessionId, 'student' => $studentId, 'status' => $status, 'user' => $userId]);
            $this->db->commit();
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function percentage(int $studentId): float
    {
        $row = $this->fetch(
            'SELECT COUNT(*) AS total,SUM(status IN (\'present\',\'late\',\'excused\')) AS present FROM attendance WHERE student_id=:student',
            ['student' => $studentId]
        );
        return (int) $row['total'] === 0 ? 0.0 : (float) $row['present'] / (float) $row['total'] * 100;
    }
}
