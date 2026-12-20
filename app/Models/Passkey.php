<?php

declare(strict_types=1);

namespace App\Models;

final class Passkey extends Model
{
    public function forUser(int $userId): array
    {
        return $this->fetchAll(
            'SELECT id,device_name,created_at,last_used_at
             FROM webauthn_credentials WHERE user_id=:user ORDER BY created_at DESC',
            ['user' => $userId]
        );
    }

    public function credentialIds(int $userId): array
    {
        $rows = $this->fetchAll(
            'SELECT credential_id FROM webauthn_credentials WHERE user_id=:user',
            ['user' => $userId]
        );
        return array_map(static fn(array $row): string => $row['credential_id'], $rows);
    }

    public function findByCredentialId(string $credentialId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT wc.*,u.name,u.email,u.status,r.name AS role
             FROM webauthn_credentials wc
             JOIN users u ON u.id=wc.user_id
             JOIN roles r ON r.id=u.role_id
             WHERE wc.credential_id=:credential'
        );
        $statement->bindValue('credential', $credentialId, \PDO::PARAM_LOB);
        $statement->execute();
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO webauthn_credentials
             (user_id,credential_id,public_key,sign_count,transports,aaguid,device_name,backed_up)
             VALUES(:user,:credential,:public_key,:sign_count,:transports,:aaguid,:device_name,:backed_up)'
        );
        $statement->bindValue('credential', $data['credential_id'], \PDO::PARAM_LOB);
        $statement->bindValue('user', (int) $data['user_id'], \PDO::PARAM_INT);
        $statement->bindValue('public_key', $data['public_key'], \PDO::PARAM_STR);
        $statement->bindValue('sign_count', (int) $data['sign_count'], \PDO::PARAM_INT);
        $statement->bindValue('transports', $data['transports'], \PDO::PARAM_STR);
        $statement->bindValue('aaguid', $data['aaguid'], \PDO::PARAM_STR);
        $statement->bindValue('device_name', $data['device_name'], \PDO::PARAM_STR);
        $statement->bindValue('backed_up', (int) $data['backed_up'], \PDO::PARAM_INT);
        $statement->execute();
        return (int) $this->db->lastInsertId();
    }

    public function used(int $credentialDbId, int $signCount): void
    {
        $statement = $this->db->prepare(
 'UPDATE webauthn_credentials SET sign_count=:sign_count,last_used_at=CURRENT_TIMESTAMP WHERE id=:id'
        );
        $statement->execute(['sign_count' => $signCount, 'id' => $credentialDbId]);
    }

    public function delete(int $credentialDbId, int $userId): void
    {
        $statement = $this->db->prepare(
            'DELETE FROM webauthn_credentials WHERE id=:id AND user_id=:user'
        );
        $statement->execute(['id' => $credentialDbId, 'user' => $userId]);
    }
}
