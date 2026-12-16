<?php

declare(strict_types=1);

namespace App\Models;

final class Instructor extends Model
{
    public function all(): array
    {
        return $this->fetchAll(
            'SELECT i.*,u.name,u.email,u.status,d.name AS department_name FROM instructors i JOIN users u ON u.id=i.user_id JOIN departments d ON d.id=i.department_id ORDER BY u.name'
        );
    }

    public function find(int $id): ?array
    {
        return $this->fetch(
            'SELECT i.*,u.name,u.email,u.status,d.name AS department_name FROM instructors i JOIN users u ON u.id=i.user_id JOIN departments d ON d.id=i.department_id WHERE i.id=:id',
            ['id' => $id]
        );
    }

    public function create(array $data): int
    {
        $this->db->beginTransaction();
        try {
            $role = $this->fetch('SELECT id FROM roles WHERE name=\'instructor\'');
            $statement = $this->db->prepare('INSERT INTO users(role_id,name,email,password_hash,status) VALUES(:role,:name,:email,:password,1)');
            $statement->execute([
                'role' => $role['id'],
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ]);
            $userId = (int) $this->db->lastInsertId();
            $statement = $this->db->prepare('INSERT INTO instructors(user_id,department_id,employee_id,phone,status) VALUES(:user,:department,:employee_id,:phone,1)');
            $statement->execute([
                'user' => $userId,
                'department' => $data['department_id'],
                'employee_id' => $data['employee_id'],
                'phone' => $data['phone'] ?: null,
            ]);
            $id = (int) $this->db->lastInsertId();
            $this->db->commit();
            return $id;
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }

    }

    public function update(int $id, array $data): void
    {
        $this->db->beginTransaction();
        try {
            $instructor = $this->find($id);
            if ($instructor === null) {
                throw new \RuntimeException('Instructor not found.');
            }
            $statement = $this->db->prepare('UPDATE users SET name=:name,email=:email WHERE id=:id');
            $statement->execute([
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'id' => $instructor['user_id'],
            ]);
            $statement = $this->db->prepare('UPDATE instructors SET department_id=:department_id,phone=:phone WHERE id=:id');
            $statement->execute([
                'department_id' => $data['department_id'],
                'phone' => $data['phone'] ?: null,
                'id' => $id,
            ]);
            $this->db->commit();
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }
}
