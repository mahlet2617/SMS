<?php

declare(strict_types=1);

namespace App\Models;

final class AcademicResults extends Model
{
    public function students(): array
    {
        return $this->fetchAll(
            'SELECT s.id,u.name,s.student_id,s.department_id,d.name AS department_name
             FROM students s JOIN users u ON u.id=s.user_id
             JOIN departments d ON d.id=s.department_id ORDER BY u.name'
        );
    }

    public function forStudent(int $studentId): array
    {
        return $this->fetchAll(
            'SELECT ar.*,s.name AS semester_name
             FROM academic_results ar JOIN semesters s ON s.id=ar.semester_id
             WHERE ar.student_id=:student ORDER BY s.start_date',
            ['student' => $studentId]
        );
    }

    public function calculate(int $studentId): array
    {
        $semesters = $this->fetchAll(
            'SELECT DISTINCT s.id,s.name
             FROM enrollments e JOIN courses c ON c.id=e.course_id
             JOIN semesters s ON s.id=c.semester_id
             JOIN grades g ON g.enrollment_id=e.id
             WHERE e.student_id=:student ORDER BY s.start_date',
            ['student' => $studentId]
        );

        $cumulativePoints = 0.0;
        $cumulativeCredits = 0.0;
        $rows = [];
        foreach ($semesters as $semester) {
            $grades = $this->fetchAll(
                'SELECT c.credit_hours,g.grade_points
                 FROM enrollments e JOIN courses c ON c.id=e.course_id
                 JOIN grades g ON g.enrollment_id=e.id
                 WHERE e.student_id=:student AND c.semester_id=:semester',
                ['student' => $studentId, 'semester' => (int) $semester['id']]
            );
            $points = 0.0;
            $credits = 0.0;
            foreach ($grades as $grade) {
                $credit = (float) $grade['credit_hours'];
                $points += (float) $grade['grade_points'] * $credit;
                $credits += $credit;
            }
            $semesterGpa = $credits > 0 ? $points / $credits : 0.0;
            $cumulativePoints += $points;
            $cumulativeCredits += $credits;
            $cumulativeGpa = $cumulativeCredits > 0 ? $cumulativePoints / $cumulativeCredits : 0.0;
            $standing = $cumulativeGpa >= 2.0 ? 'Good Standing' : ($cumulativeGpa >= 1.0 ? 'Academic Warning' : 'Academic Probation');
            $rows[] = [
                'semester_id' => (int) $semester['id'],
                'semester_name' => $semester['name'],
                'semester_gpa' => round($semesterGpa, 2),
                'cumulative_gpa' => round($cumulativeGpa, 2),
                'academic_standing' => $standing,
            ];
        }

        $this->db->beginTransaction();
        try {
            $upsert = $this->db->prepare(
                'INSERT INTO academic_results(student_id,semester_id,semester_gpa,cumulative_gpa,academic_standing)
                 VALUES(:student,:semester,:semester_gpa,:cumulative_gpa,:standing)
                 ON DUPLICATE KEY UPDATE semester_gpa=VALUES(semester_gpa),
                 cumulative_gpa=VALUES(cumulative_gpa),academic_standing=VALUES(academic_standing),
                 calculated_at=CURRENT_TIMESTAMP'
            );
            foreach ($rows as $row) {
                $upsert->execute([
                    'student' => $studentId,
                    'semester' => $row['semester_id'],
                    'semester_gpa' => $row['semester_gpa'],
                    'cumulative_gpa' => $row['cumulative_gpa'],
                    'standing' => $row['academic_standing'],
                ]);
            }
            $this->db->commit();
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }

        $settings = $this->fetchAll(
            "SELECT setting_key,setting_value FROM system_settings
             WHERE setting_key IN ('graduation_min_credits','graduation_min_gpa')"
        );
        $settingValues = [];
        foreach ($settings as $setting) {
            $settingValues[$setting['setting_key']] = $setting['setting_value'];
        }
        $requiredCredits = (float) ($settingValues['graduation_min_credits'] ?? 120);
        $requiredGpa = (float) ($settingValues['graduation_min_gpa'] ?? 2.0);
        $completedCredits = (float) ($this->fetch(
            'SELECT COALESCE(SUM(c.credit_hours),0) AS total
             FROM enrollments e JOIN courses c ON c.id=e.course_id
             JOIN grades g ON g.enrollment_id=e.id
             WHERE e.student_id=:student AND g.grade_points>0',
            ['student' => $studentId]
        )['total'] ?? 0);
        $cgpa = (float) ($rows[array_key_last($rows)]['cumulative_gpa'] ?? 0);
        return [
            'rows' => $rows,
            'cgpa' => $cgpa,
            'completed_credits' => $completedCredits,
            'required_credits' => $requiredCredits,
            'eligible' => $completedCredits >= $requiredCredits && $cgpa >= $requiredGpa,
        ];
    }
}
