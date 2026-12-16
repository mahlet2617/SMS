<?php

declare(strict_types=1);

namespace App\Models;

final class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        return $this->fetch(
            'SELECT u.*, r.name AS role FROM users u JOIN roles r ON r.id=u.role_id WHERE u.email=:email',
            ['email' => strtolower(trim($email))]
        );
    }

    public function find(int $id): ?array
    {
        return $this->fetch(
            'SELECT u.*, r.name AS role FROM users u JOIN roles r ON r.id=u.role_id WHERE u.id=:id',
            ['id' => $id]
        );
    }

    public function updatePassword(int $id, string $hash): void
    {
        $statement = $this->db->prepare('UPDATE users SET password_hash=:hash WHERE id=:id');
        $statement->execute(['hash' => $hash, 'id' => $id]);
    }

    public function touchLogin(int $id): void
    {
        $statement = $this->db->prepare('UPDATE users SET last_login_at=CURRENT_TIMESTAMP WHERE id=:id');
        $statement->execute(['id' => $id]);
    }
}
