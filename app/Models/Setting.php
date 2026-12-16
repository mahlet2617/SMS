<?php

declare(strict_types=1);

namespace App\Models;

final class Setting extends Model
{
    public function all(): array
    {
        return $this->fetchAll('SELECT * FROM system_settings ORDER BY setting_key');
    }

    public function update(string $key, string $value): void
    {
        $statement = $this->db->prepare('UPDATE system_settings SET setting_value=:value WHERE setting_key=:key');
        $statement->execute(['key' => $key, 'value' => $value]);
    }
}
