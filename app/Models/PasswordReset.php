<?php

declare(strict_types=1);

namespace App\Models;

final class PasswordReset extends Model
{
    public function request(string $email): bool
    {
        $user = (new User())->findByEmail($email);
        if ($user === null) {
            return false;
        }
        $token = bin2hex(random_bytes(32));
        $statement = $this->db->prepare('INSERT INTO password_resets(user_id,token_hash,expires_at) VALUES(:user,:hash,DATE_ADD(CURRENT_TIMESTAMP,INTERVAL 1 HOUR))');
        $statement->execute(['user' => $user['id'], 'hash' => hash('sha256', $token)]);
        $link = rtrim(getenv('APP_BASE_URL') ?: 'http://127.0.0.1:8000', '/') . '/password/reset?token=' . urlencode($token);
        $body = "Use this secure link to reset your University SMS password:\n\n{$link}\n\nThe link expires in one hour.";
        return mail($email, 'University SMS password reset', $body, 'From: ' . (getenv('MAIL_FROM') ?: 'noreply@sms.local'));
    }

    public function reset(string $token, string $password): bool
    {
        $hash = hash('sha256', $token);
        $this->db->beginTransaction();
        try {
            $reset = $this->fetch(
                'SELECT * FROM password_resets WHERE token_hash=:hash AND used_at IS NULL AND expires_at>CURRENT_TIMESTAMP FOR UPDATE',
                ['hash' => $hash]
            );
            if ($reset === null) {
                $this->db->rollBack();
                return false;
            }
            $statement = $this->db->prepare('UPDATE users SET password_hash=:password WHERE id=:id');
            $statement->execute([
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'id' => $reset['user_id'],
            ]);
            $statement = $this->db->prepare('UPDATE password_resets SET used_at=CURRENT_TIMESTAMP WHERE id=:id');
            $statement->execute(['id' => $reset['id']]);
            $this->db->commit();
            return true;
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }
}
