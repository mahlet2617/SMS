<?php

declare(strict_types=1);

namespace App\Models;

final class Academic extends Model
{
    public function semesters(): array
    {
        return $this->fetchAll(
            'SELECT s.*,ay.name AS academic_year_name FROM semesters s JOIN academic_years ay ON ay.id=s.academic_year_id WHERE s.status=1 ORDER BY ay.start_date DESC,s.start_date DESC'
        );
    }
}
