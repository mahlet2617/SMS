<?php

declare(strict_types=1);

namespace App\Models;

final class Course extends Model
{
    public function all(string $query = '', int $departmentId = 0): array
    {
        $where = ['1=1'];
        $params = [];
        if ($query !== '') {
            $where[] = '(c.code LIKE :query OR c.name LIKE :query)';
            $params['query'] = '%' . $query . '%';
        }
        if ($departmentId > 0) {
            $where[] = 'c.department_id=:department';
            $params['department'] = $departmentId;
        }
        return $this->fetchAll(
            'SELECT c.*,d.name AS department_name,s.name AS semester_name,ay.name AS academic_year_name,
             (SELECT COUNT(*) FROM enrollments e WHERE e.course_id=c.id AND e.status IN (\'approved\',\'pending\')) AS enrolled
             FROM courses c JOIN departments d ON d.id=c.department_id JOIN semesters s ON s.id=c.semester_id
             JOIN academic_years ay ON ay.id=s.academic_year_id
             WHERE ' . implode(' AND ', $where) . ' ORDER BY c.code',
            $params
        );
    }

    public function allForInstructor(int $userId, string $query = ''): array
    {
        $params = ['user' => $userId];
        $where = 'i.user_id=:user';
        if ($query !== '') {
            $where .= ' AND (c.code LIKE :query OR c.name LIKE :query)';
            $params['query'] = '%' . $query . '%';
        }
        return $this->fetchAll(
            'SELECT c.*,d.name AS department_name,s.name AS semester_name,ay.name AS academic_year_name,
             (SELECT COUNT(*) FROM enrollments e WHERE e.course_id=c.id AND e.status IN (\'approved\',\'pending\')) AS enrolled
             FROM course_instructors ci JOIN instructors i ON i.id=ci.instructor_id JOIN courses c ON c.id=ci.course_id
             JOIN departments d ON d.id=c.department_id JOIN semesters s ON s.id=c.semester_id JOIN academic_years ay ON ay.id=s.academic_year_id
             WHERE ' . $where . ' ORDER BY c.code',
            $params
        );
    }

    public function find(int $id): ?array
    {
        return $this->fetch(
            'SELECT c.*,d.name AS department_name,s.name AS semester_name,ay.name AS academic_year_name FROM courses c JOIN departments d ON d.id=c.department_id JOIN semesters s ON s.id=c.semester_id JOIN academic_years ay ON ay.id=s.academic_year_id WHERE c.id=:id',
            ['id' => $id]
        );
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare('INSERT INTO courses(department_id,semester_id,code,name,credit_hours,capacity,description,status) VALUES(:department_id,:semester_id,:code,:name,:credit_hours,:capacity,:description,1)');
        $statement->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $statement = $this->db->prepare('UPDATE courses SET department_id=:department_id,semester_id=:semester_id,code=:code,name=:name,credit_hours=:credit_hours,capacity=:capacity,description=:description WHERE id=:id');
        $statement->execute([...$data, 'id' => $id]);
    }

    public function deactivate(int $id): void
    {
        $statement = $this->db->prepare('UPDATE courses SET status=0 WHERE id=:id');
        $statement->execute(['id' => $id]);
    }

    public function assignInstructor(int $courseId, int $instructorId): void
    {
        $statement = $this->db->prepare('INSERT IGNORE INTO course_instructors(course_id,instructor_id) VALUES(:course,:instructor)');
        $statement->execute(['course' => $courseId, 'instructor' => $instructorId]);
    }

    public function instructors(int $courseId): array
    {
        return $this->fetchAll(
            'SELECT i.*,u.name,u.email FROM course_instructors ci JOIN instructors i ON i.id=ci.instructor_id JOIN users u ON u.id=i.user_id WHERE ci.course_id=:course ORDER BY u.name',
            ['course' => $courseId]
        );
    }

    public function isInstructorForCourse(int $courseId, int $userId): bool
    {
        $row = $this->fetch(
            'SELECT COUNT(*) AS total FROM course_instructors ci JOIN instructors i ON i.id=ci.instructor_id WHERE ci.course_id=:course AND i.user_id=:user',
            ['course' => $courseId, 'user' => $userId]
        );
        return (int) $row['total'] > 0;
    }
}
