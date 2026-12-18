<?php

declare(strict_types=1);

namespace App\Models;

final class GradeWorkflow extends Model
{
    public function requestCorrection(int $gradeId, int $requestedBy, float $score, string $reason): int
    {
        if ($score < 0 || $score > 100 || trim($reason) === '') {
            throw new \InvalidArgumentException('Correction score and reason are required.');
        }
        $statement = $this->db->prepare(
            'INSERT INTO grade_correction_requests(grade_id,requested_by,requested_score,reason,status)
             VALUES(:grade,:requested,:score,:reason,"pending")'
        );
        $statement->execute([
            'grade' => $gradeId,
            'requested' => $requestedBy,
            'score' => $score,
            'reason' => trim($reason),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function approveCorrection(int $requestId, int $reviewerId): void
    {
        $request = $this->fetch(
            'SELECT * FROM grade_correction_requests WHERE id=:id',
            ['id' => $requestId]
        );
        if ($request === null || $request['status'] !== 'pending') {
            throw new \RuntimeException('Correction request is not pending.');
        }
        $grade = $this->fetch(
            'SELECT * FROM grades WHERE id=:id',
            ['id' => (int) $request['grade_id']]
        );
        if ($grade === null) {
            throw new \RuntimeException('Grade not found.');
        }
        $rule = $this->fetch(
            'SELECT letter,grade_points FROM grading_rules
             WHERE status=1 AND :score BETWEEN min_score AND max_score
             ORDER BY min_score DESC LIMIT 1',
            ['score' => (float) $request['requested_score']]
        );
        if ($rule === null) {
            throw new \RuntimeException('No grading rule matches corrected score.');
        }

        $this->db->beginTransaction();
        try {
            $history = $this->db->prepare(
                'INSERT INTO grade_history(grade_id,enrollment_id,old_score,old_letter_grade,old_grade_points,
                 new_score,new_letter_grade,new_grade_points,changed_by,reason)
                 VALUES(:grade,:enrollment,:old_score,:old_letter,:old_points,:new_score,:new_letter,:new_points,:changed,:reason)'
            );
            $history->execute([
                'grade' => (int) $grade['id'],
                'enrollment' => (int) $grade['enrollment_id'],
                'old_score' => $grade['score'],
                'old_letter' => $grade['letter_grade'],
                'old_points' => $grade['grade_points'],
                'new_score' => (float) $request['requested_score'],
                'new_letter' => $rule['letter'],
                'new_points' => $rule['grade_points'],
                'changed' => $reviewerId,
                'reason' => $request['reason'],
            ]);
            $update = $this->db->prepare(
                'UPDATE grades SET score=:score,letter_grade=:letter,grade_points=:points,
                 approval_status="approved",published_at=CURRENT_TIMESTAMP,approved_by=:reviewer
                 WHERE id=:id'
            );
            $update->execute([
                'score' => (float) $request['requested_score'],
                'letter' => $rule['letter'],
                'points' => $rule['grade_points'],
                'reviewer' => $reviewerId,
                'id' => (int) $grade['id'],
            ]);
            $review = $this->db->prepare(
                'UPDATE grade_correction_requests SET status="approved",reviewed_by=:reviewer,
                 reviewed_at=CURRENT_TIMESTAMP WHERE id=:id'
            );
            $review->execute(['reviewer' => $reviewerId, 'id' => $requestId]);
            $this->db->commit();
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function pending(): array
    {
        return $this->fetchAll(
            'SELECT r.*,g.score AS current_score,u.name AS requester_name
             FROM grade_correction_requests r JOIN grades g ON g.id=r.grade_id
             JOIN users u ON u.id=r.requested_by
             WHERE r.status="pending" ORDER BY r.created_at'
        );
    }
}
