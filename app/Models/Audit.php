<?php

declare(strict_types=1);

namespace App\Models;

final class Audit extends Model
{
    public function log(?int $userId, string $action, string $description): void
    {
        $statement = $this->db->prepare('INSERT INTO audit_logs(user_id,action,description,ip_address) VALUES(:user,:action,:description,:ip)');
        $statement->execute([
            'user' => $userId,
            'action' => $action,
            'description' => $description,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    }

    public function recent(int $limit = 50): array
    {
        return $this->fetchAll(
            'SELECT a.*,u.name FROM audit_logs a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.created_at DESC LIMIT :limit',
            ['limit' => $limit]
        );
    }
}
