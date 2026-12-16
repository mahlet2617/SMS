<?php

declare(strict_types=1);

namespace App\Models;

final class Notification extends Model
{
    public function forUser(int $userId): array
    {
        return $this->fetchAll('SELECT * FROM notifications WHERE user_id=:user ORDER BY created_at DESC LIMIT 20', ['user' => $userId]);
    }

    public function countUnread(int $userId): int
    {
        $row = $this->fetch('SELECT COUNT(*) AS total FROM notifications WHERE user_id=:user AND is_read=0', ['user' => $userId]);
        return (int) ($row['total'] ?? 0);
    }

    public function create(int $userId, string $title, string $message, string $type = 'info'): void
    {
        $statement = $this->db->prepare('INSERT INTO notifications(user_id,title,message,type) VALUES(:user,:title,:message,:type)');
        $statement->execute(['user' => $userId, 'title' => $title, 'message' => $message, 'type' => $type]);
    }

    public function markRead(int $id, int $userId): void
    {
        $statement = $this->db->prepare('UPDATE notifications SET is_read=1 WHERE id=:id AND user_id=:user');
        $statement->execute(['id' => $id, 'user' => $userId]);
    }
}
