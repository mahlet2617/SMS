<?php

declare(strict_types=1);

namespace App\Models;

final class Student extends Model
{
    public function paginate(string $query, int $status, int $departmentId, int $page, int $perPage): array
    {
        $where = ['u.status=:status'];
        $params = ['status' => $status];
        if ($query !== '') {
            $where[] = '(u.name LIKE :query OR u.email LIKE :query OR s.student_id LIKE :query)';
            $params['query'] = '%' . $query . '%';
        }
        if ($departmentId > 0) {
            $where[] = 's.department_id=:department';
            $params['department'] = $departmentId;
        }
        $sql = 'FROM students s JOIN users u ON u.id=s.user_id JOIN departments d ON d.id=s.department_id WHERE ' . implode(' AND ', $where);
        $count = $this->fetch('SELECT COUNT(*) AS total ' . $sql, $params);
        $offset = ($page - 1) * $perPage;
        $params['limit'] = $perPage;
        $params['offset'] = $offset;
        $rows = $this->fetchAll(
            'SELECT s.*,u.name,u.email,u.status,d.name AS department_name ' . $sql . ' ORDER BY s.id DESC LIMIT :limit OFFSET :offset',
            $params
        );
        return ['rows' => $rows, 'total' => (int) $count['total']];
    }

    public function find(int $id): ?array
    {
        return $this->fetch(
            'SELECT s.*,u.name,u.email,u.status,d.name AS department_name FROM students s JOIN users u ON u.id=s.user_id JOIN departments d ON d.id=s.department_id WHERE s.id=:id',
            ['id' => $id]
        );
    }

    public function findByUserId(int $userId): ?array
    {
        return $this->fetch(
            'SELECT s.*,u.name,u.email,u.status,d.name AS department_name FROM students s JOIN users u ON u.id=s.user_id JOIN departments d ON d.id=s.department_id WHERE s.user_id=:user',
            ['user' => $userId]
        );
    }

    public function findByStudentId(string $studentId): ?array
    {
        return $this->fetch(
            'SELECT s.*,u.name,u.email,u.status,d.name AS department_name FROM students s JOIN users u ON u.id=s.user_id JOIN departments d ON d.id=s.department_id WHERE s.student_id=:student_id',
            ['student_id' => $studentId]
        );
    }

    public function create(array $data): int
    {
        $this->db->beginTransaction();
        try {
            $role = $this->fetch('SELECT id FROM roles WHERE name=\'student\'');
            $statement = $this->db->prepare('INSERT INTO users(role_id,name,email,password_hash,status) VALUES(:role,:name,:email,:password,1)');
            $statement->execute([
                'role' => $role['id'],
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ]);
            $userId = (int) $this->db->lastInsertId();
            $statement = $this->db->prepare('INSERT INTO students(user_id,department_id,student_id,phone,study_year,registration_date,status) VALUES(:user,:department,:student_id,:phone,:study_year,:registration_date,1)');
            $statement->execute([
                'user' => $userId,
                'department' => $data['department_id'],
                'student_id' => $data['student_id'],
                'phone' => $data['phone'] ?: null,
                'study_year' => $data['study_year'],
                'registration_date' => $data['registration_date'],
            ]);
            $id = (int) $this->db->lastInsertId();
            $this->db->commit();
            return $id;
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function deactivate(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $student = $this->find($id);
            if ($student === null) {
                throw new \RuntimeException('Student not found.');
            }
            $statement = $this->db->prepare('UPDATE users SET status=0 WHERE id=:id');
            $statement->execute(['id' => $student['user_id']]);
            $statement = $this->db->prepare('UPDATE students SET status=0 WHERE id=:id');
            $statement->execute(['id' => $id]);
            $this->db->commit();
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }

    }

    public function update(int $id, array $data): void
    {
        $this->db->beginTransaction();
        try {
            $student = $this->find($id);
            if ($student === null) {
                throw new \RuntimeException('Student not found.');
            }
            $statement = $this->db->prepare('UPDATE users SET name=:name,email=:email WHERE id=:id');
            $statement->execute([
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'id' => $student['user_id'],
            ]);
            $statement = $this->db->prepare('UPDATE students SET student_id=:student_id,department_id=:department_id,phone=:phone,study_year=:study_year,registration_date=:registration_date WHERE id=:id');
            $statement->execute([
                'student_id' => $data['student_id'],
                'department_id' => $data['department_id'],
                'phone' => $data['phone'] ?: null,
                'study_year' => $data['study_year'],
                'registration_date' => $data['registration_date'],
                'id' => $id,
            ]);
            $this->db->commit();
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }
}
