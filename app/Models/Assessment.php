<?php

declare(strict_types=1);

namespace App\Models;

final class Assessment extends Model
{
    public function forCourse(int $courseId): array
    {
        return $this->fetchAll(
            'SELECT a.*,COALESCE(SUM(a2.weight),0) AS assigned_weight
             FROM assessments a
             LEFT JOIN assessments a2 ON a2.course_id=a.course_id AND a2.status=1
             WHERE a.course_id=:course GROUP BY a.id ORDER BY a.name',
            ['course' => $courseId]
        );
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO assessments(course_id,name,assessment_type,weight,max_score,status)
             VALUES(:course,:name,:type,:weight,:max,1)'
        );
        $statement->execute([
            'course' => (int) $data['course_id'],
            'name' => $data['name'],
            'type' => $data['assessment_type'],
            'weight' => (float) $data['weight'],
            'max' => (float) $data['max_score'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function enrolledStudents(int $courseId): array
    {
        return $this->fetchAll(
            'SELECT e.id AS enrollment_id,u.name,u.email,s.student_id
             FROM enrollments e JOIN students s ON s.id=e.student_id
             JOIN users u ON u.id=s.user_id
             WHERE e.course_id=:course AND e.status=\'approved\' ORDER BY u.name',
            ['course' => $courseId]
        );
    }

    public function saveScore(int $assessmentId, int $enrollmentId, float $score, int $enteredBy): void
    {
        $assessment = $this->fetch(
            'SELECT max_score FROM assessments WHERE id=:id',
            ['id' => $assessmentId]
        );
        if ($assessment === null) {
            throw new \RuntimeException('Assessment not found.');
        }
        if ($score < 0 || $score > (float) $assessment['max_score']) {
            throw new \RuntimeException('Assessment score is outside the allowed range.');
        }
        $statement = $this->db->prepare(
            'INSERT INTO assessment_grades(assessment_id,enrollment_id,score,entered_by)
             VALUES(:assessment,:enrollment,:score,:entered)
             ON DUPLICATE KEY UPDATE score=VALUES(score),entered_by=VALUES(entered_by)'
        );
        $statement->execute([
            'assessment' => $assessmentId,
            'enrollment' => $enrollmentId,
            'score' => $score,
            'entered' => $enteredBy,
        ]);
    }

    public function publishFinalGrades(int $courseId, int $enteredBy): int
    {
        $assessments = $this->fetchAll(
            'SELECT id,name,max_score,weight FROM assessments
             WHERE course_id=:course AND status=1 ORDER BY id',
            ['course' => $courseId]
        );
        if ($assessments === []) {
            throw new \RuntimeException('No assessments are configured for this course.');
        }
        $weight = array_sum(array_map(static fn(array $row): float => (float) $row['weight'], $assessments));
        if (abs($weight - 100) > 0.01) {
            throw new \RuntimeException('Active assessment weights must total 100%.');
        }

        $students = $this->enrolledStudents($courseId);
        foreach ($students as $student) {
            foreach ($assessments as $assessment) {
                $score = $this->fetch(
                    'SELECT score FROM assessment_grades
                     WHERE assessment_id=:assessment AND enrollment_id=:enrollment',
                    ['assessment' => (int) $assessment['id'], 'enrollment' => (int) $student['enrollment_id']]
                );
                if ($score === null) {
                    throw new \RuntimeException('Every student needs every assessment score before publication.');
                }
            }
        }

        $this->db->beginTransaction();
        try {
            $published = 0;
            foreach ($students as $student) {
                $weightedScore = 0.0;
                foreach ($assessments as $assessment) {
                    $scoreRow = $this->fetch(
                        'SELECT score FROM assessment_grades
                         WHERE assessment_id=:assessment AND enrollment_id=:enrollment',
                        ['assessment' => (int) $assessment['id'], 'enrollment' => (int) $student['enrollment_id']]
                    );
                    $ratio = (float) $scoreRow['score'] / (float) $assessment['max_score'];
                    $weightedScore += $ratio * (float) $assessment['weight'];
                }
                $finalScore = round($weightedScore, 2);
                $rule = $this->fetch(
                    'SELECT letter,grade_points FROM grading_rules
                     WHERE status=1 AND :score BETWEEN min_score AND max_score
                     ORDER BY min_score DESC LIMIT 1',
                    ['score' => $finalScore]
                );
                if ($rule === null) {
                    throw new \RuntimeException('No active grading rule matches a calculated final score.');
                }
                $statement = $this->db->prepare(
                    'INSERT INTO grades(enrollment_id,score,letter_grade,grade_points,entered_by)
                     VALUES(:enrollment,:score,:letter,:points,:entered)
                     ON DUPLICATE KEY UPDATE score=VALUES(score),letter_grade=VALUES(letter_grade),
                     grade_points=VALUES(grade_points),entered_by=VALUES(entered_by)'
                );
                $statement->execute([
                    'enrollment' => (int) $student['enrollment_id'],
                    'score' => $finalScore,
                    'letter' => $rule['letter'],
                    'points' => $rule['grade_points'],
                    'entered' => $enteredBy,
                ]);
                $gradeId = (int) $this->db->lastInsertId();
                if ($gradeId === 0) {
                    $gradeId = (int) $this->fetch(
                        'SELECT id FROM grades WHERE enrollment_id=:enrollment',
                        ['enrollment' => (int) $student['enrollment_id']]
                    )['id'];
                }
                $this->db->prepare(
                    'UPDATE grades SET approval_status="approved",published_at=CURRENT_TIMESTAMP,
                     approved_by=:approver WHERE id=:id'
                )->execute(['approver' => $enteredBy, 'id' => $gradeId]);
                ++$published;
            }
            $this->db->commit();
            return $published;
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }
}
