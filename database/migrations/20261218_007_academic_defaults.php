<?php

declare(strict_types=1);

return static function (PDO $db): void {
    $statement = $db->prepare(
        'INSERT INTO system_settings(setting_key,setting_value)
         VALUES(:key,:value)
         ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key)'
    );
    $statement->execute(['key' => 'graduation_min_credits', 'value' => '120']);
    $statement->execute(['key' => 'graduation_min_gpa', 'value' => '2.00']);
};
