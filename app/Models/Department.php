<?php

declare(strict_types=1);

namespace App\Models;

final class Department extends Model
{
    public function all(): array
    {
        return $this->fetchAll('SELECT * FROM departments ORDER BY name');
    }

    public function find(int $id): ?array
    {
        return $this->fetch('SELECT * FROM departments WHERE id=:id', ['id' => $id]);
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare('INSERT INTO departments(name,code,description,status) VALUES(:name,:code,:description,1)');
        $statement->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $statement = $this->db->prepare('UPDATE departments SET name=:name,code=:code,description=:description WHERE id=:id');
        $statement->execute([...$data, 'id' => $id]);
    }

    public function deactivate(int $id): void
    {
        $statement = $this->db->prepare('UPDATE departments SET status=0 WHERE id=:id');
        $statement->execute(['id' => $id]);
    }

    public function stats(): array
    {
        return $this->fetchAll(
            'SELECT d.name,COUNT(DISTINCT s.id) AS students,COUNT(DISTINCT i.id) AS instructors,COUNT(DISTINCT c.id) AS courses FROM departments d LEFT JOIN students s ON s.department_id=d.id LEFT JOIN instructors i ON i.department_id=d.id LEFT JOIN courses c ON c.department_id=d.id GROUP BY d.id,d.name ORDER BY d.name'
        );
    }

    public function statsById(int $departmentId): array
    {
        $row = $this->fetch(
            'SELECT d.name,COUNT(DISTINCT s.id) AS students,COUNT(DISTINCT i.id) AS instructors,
                    COUNT(DISTINCT c.id) AS courses
             FROM departments d
             LEFT JOIN students s ON s.department_id=d.id
             LEFT JOIN instructors i ON i.department_id=d.id
             LEFT JOIN courses c ON c.department_id=d.id
             WHERE d.id=:department
             GROUP BY d.id,d.name',
            ['department' => $departmentId]
        );
        return $row ?? [];
    }
}
