<?php

declare(strict_types=1);

namespace App\Models;

final class Grade extends Model
{
    public function save(int $enrollmentId, float $score, int $enteredBy): void
    {
        if ($score < 0 || $score > 100) {
            throw new \InvalidArgumentException('Grade must be between 0 and 100.');
        }
        $rule = $this->fetch('SELECT letter,grade_points FROM grading_rules WHERE status=1 AND :score BETWEEN min_score AND max_score ORDER BY min_score DESC LIMIT 1', ['score' => $score]);
        if ($rule === null) {
            throw new \RuntimeException('No grading rule matches the score.');
        }
        $statement = $this->db->prepare(
            'INSERT INTO grades(enrollment_id,score,letter_grade,grade_points,entered_by) VALUES(:enrollment,:score,:letter,:points,:entered)
             ON DUPLICATE KEY UPDATE score=VALUES(score),letter_grade=VALUES(letter_grade),grade_points=VALUES(grade_points),entered_by=VALUES(entered_by)'
        );
        $statement->execute([
            'enrollment' => $enrollmentId,
            'score' => $score,
            'letter' => $rule['letter'],
            'points' => $rule['grade_points'],
            'entered' => $enteredBy,
        ]);
    }

    public function transcript(int $studentId): array
    {
        return $this->fetchAll(
            'SELECT c.code,c.name,c.credit_hours,s.name AS semester_name,ay.name AS academic_year_name,g.score,g.letter_grade,g.grade_points
             FROM enrollments e JOIN courses c ON c.id=e.course_id JOIN semesters s ON s.id=c.semester_id JOIN academic_years ay ON ay.id=s.academic_year_id
             LEFT JOIN grades g ON g.enrollment_id=e.id WHERE e.student_id=:student AND e.status=\'approved\' ORDER BY ay.start_date,s.start_date,c.code',
            ['student' => $studentId]
        );
    }

    public function forCourse(int $courseId): array
    {
        return $this->fetchAll(
            'SELECT e.id AS enrollment_id,s.student_id,u.name,g.score,g.letter_grade,g.grade_points FROM enrollments e JOIN students s ON s.id=e.student_id JOIN users u ON u.id=s.user_id LEFT JOIN grades g ON g.enrollment_id=e.id WHERE e.course_id=:course AND e.status=\'approved\' ORDER BY u.name',
            ['course' => $courseId]
        );
    }
}
