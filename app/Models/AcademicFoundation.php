<?php

declare(strict_types=1);

namespace App\Models;

final class AcademicFoundation extends Model
{
    public function faculties(): array
    {
        return $this->fetchAll('SELECT f.*,u.name AS dean_name FROM faculties f LEFT JOIN users u ON u.id=f.dean_user_id ORDER BY f.name');
    }

    public function programs(): array
    {
        return $this->fetchAll(
            'SELECT p.*,f.name AS faculty_name,d.name AS department_name
             FROM programs p LEFT JOIN faculties f ON f.id=p.faculty_id
             LEFT JOIN departments d ON d.id=p.department_id ORDER BY p.name'
        );
    }

    public function sections(): array
    {
        return $this->fetchAll(
            'SELECT cs.*,c.code AS course_code,c.name AS course_name,s.name AS semester_name
             FROM course_sections cs JOIN courses c ON c.id=cs.course_id
             JOIN semesters s ON s.id=cs.semester_id ORDER BY cs.id DESC'
        );
    }

    public function announcements(): array
    {
        return $this->fetchAll(
            'SELECT a.*,u.name AS author_name,c.code AS course_code
             FROM announcements a JOIN users u ON u.id=a.author_user_id
             LEFT JOIN courses c ON c.id=a.course_id
             ORDER BY a.created_at DESC'
        );
    }

    public function prerequisites(): array
    {
        return $this->fetchAll(
            'SELECT cp.course_id,cp.prerequisite_course_id,c.code AS course_code,c.name AS course_name,
                    p.code AS prerequisite_code,p.name AS prerequisite_name
             FROM course_prerequisites cp
             JOIN courses c ON c.id=cp.course_id
             JOIN courses p ON p.id=cp.prerequisite_course_id
             ORDER BY c.code,p.code'
        );
    }

    public function classrooms(): array
    {
        return $this->fetchAll('SELECT * FROM classrooms ORDER BY name');
    }

    public function schedules(): array
    {
        return $this->fetchAll(
            'SELECT ss.*,cs.code AS section_code,c.code AS course_code,c.name AS course_name,
                    r.name AS classroom_name,r.building
             FROM section_schedules ss
             JOIN course_sections cs ON cs.id=ss.section_id
             JOIN courses c ON c.id=cs.course_id
             LEFT JOIN classrooms r ON r.id=ss.classroom_id
             ORDER BY ss.day_of_week,ss.start_time'
        );
    }

    public function addPrerequisite(int $courseId, int $prerequisiteId): void
    {
        if ($courseId === $prerequisiteId) {
            throw new \RuntimeException('A course cannot be its own prerequisite.');
        }
        $statement = $this->db->prepare(
            'INSERT IGNORE INTO course_prerequisites(course_id,prerequisite_course_id)
             VALUES(:course,:prerequisite)'
        );
        $statement->execute(['course' => $courseId, 'prerequisite' => $prerequisiteId]);
    }

    public function removePrerequisite(int $courseId, int $prerequisiteId): void
    {
        $statement = $this->db->prepare(
            'DELETE FROM course_prerequisites WHERE course_id=:course AND prerequisite_course_id=:prerequisite'
        );
        $statement->execute(['course' => $courseId, 'prerequisite' => $prerequisiteId]);
    }

    public function addPrerequisiteSafe(int $courseId, int $prerequisiteId): void
    {
        if ($courseId < 1 || $prerequisiteId < 1) {
            throw new \RuntimeException('A valid course and prerequisite are required.');
        }
        if ($courseId === $prerequisiteId) {
            throw new \RuntimeException('A course cannot be its own prerequisite.');
        }
        $courses = $this->fetchAll('SELECT id FROM courses');
        $known = array_map(static fn(array $row): int => (int) $row['id'], $courses);
        if (!in_array($courseId, $known, true) || !in_array($prerequisiteId, $known, true)) {
            throw new \RuntimeException('Course or prerequisite does not exist.');
        }
        $edges = $this->fetchAll('SELECT course_id,prerequisite_course_id FROM course_prerequisites');
        $graph = [];
        foreach ($edges as $edge) {
            $graph[(int) $edge['course_id']][] = (int) $edge['prerequisite_course_id'];
        }
        $seen = [];
        $visit = function (int $node) use (&$visit, &$seen, $graph, $courseId): bool {
            if ($node === $courseId) {
                return true;
            }
            if (isset($seen[$node])) {
                return false;
            }
            $seen[$node] = true;
            foreach ($graph[$node] ?? [] as $next) {
                if ($visit($next)) {
                    return true;
                }
            }
            return false;
        };
        if ($visit($prerequisiteId)) {
            throw new \RuntimeException('This prerequisite would create a circular dependency.');
        }
        $this->addPrerequisite($courseId, $prerequisiteId);
    }

    public function createClassroom(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO classrooms(name,building,capacity,status) VALUES(:name,:building,:capacity,1)'
        );
        $statement->execute([
            'name' => trim((string) $data['name']),
            'building' => trim((string) $data['building']) ?: null,
            'capacity' => (int) $data['capacity'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateClassroom(int $id, array $data): void
    {
        $capacity = (int) $data['capacity'];
        if ($capacity < 1 || trim((string) $data['name']) === '') {
            throw new \RuntimeException('Classroom name and positive capacity are required.');
        }
        $statement = $this->db->prepare(
            'UPDATE classrooms SET name=:name,building=:building,capacity=:capacity WHERE id=:id'
        );
        $statement->execute([
            'id' => $id,
            'name' => trim((string) $data['name']),
            'building' => trim((string) $data['building']) ?: null,
            'capacity' => $capacity,
        ]);
    }

    public function deleteClassroom(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM classrooms WHERE id=:id');
        $statement->execute(['id' => $id]);
    }

    public function createSchedule(array $data): int
    {
        $sectionId = (int) $data['section_id'];
        $classroomId = (int) $data['classroom_id'] ?: null;
        $day = (int) $data['day_of_week'];
        $start = (string) $data['start_time'];
        $end = (string) $data['end_time'];
        if ($day < 1 || $day > 7 || $start === '' || $end === '' || $end <= $start) {
            throw new \RuntimeException('Invalid schedule day or time range.');
        }

        $statement = $this->db->prepare(
            'SELECT 1 FROM section_schedules
             WHERE section_id=:section AND day_of_week=:day
             AND start_time < :end AND end_time > :start LIMIT 1'
        );
        $statement->execute(['section' => $sectionId, 'day' => $day, 'start' => $start, 'end' => $end]);
        if ($statement->fetchColumn()) {
            throw new \RuntimeException('This section already has a conflicting schedule.');
        }

        if ($classroomId !== null) {
            $statement = $this->db->prepare(
                'SELECT 1 FROM section_schedules
                 WHERE classroom_id=:classroom AND day_of_week=:day
                 AND start_time < :end AND end_time > :start LIMIT 1'
            );
            $statement->execute(['classroom' => $classroomId, 'day' => $day, 'start' => $start, 'end' => $end]);
            if ($statement->fetchColumn()) {
                throw new \RuntimeException('The classroom is already scheduled at that time.');
            }
        }

        $statement = $this->db->prepare(
            'INSERT INTO section_schedules(section_id,classroom_id,day_of_week,start_time,end_time)
             VALUES(:section,:classroom,:day,:start,:end)'
        );
        $statement->execute([
            'section' => $sectionId,
            'classroom' => $classroomId,
            'day' => $day,
            'start' => $start,
            'end' => $end,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateSchedule(int $id, array $data): void
    {
        $sectionId = (int) $data['section_id'];
        $classroomId = (int) $data['classroom_id'] ?: null;
        $day = (int) $data['day_of_week'];
        $start = (string) $data['start_time'];
        $end = (string) $data['end_time'];
        if ($sectionId < 1 || $day < 1 || $day > 7 || $start === '' || $end === '' || $end <= $start) {
            throw new \RuntimeException('Invalid schedule section, day, or time range.');
        }

        $statement = $this->db->prepare(
            'SELECT 1 FROM section_schedules
             WHERE id<>:id AND section_id=:section AND day_of_week=:day
             AND start_time < :end AND end_time > :start LIMIT 1'
        );
        $statement->execute(['id' => $id, 'section' => $sectionId, 'day' => $day, 'start' => $start, 'end' => $end]);
        if ($statement->fetchColumn()) {
            throw new \RuntimeException('This section already has a conflicting schedule.');
        }
        if ($classroomId !== null) {
            $statement = $this->db->prepare(
                'SELECT 1 FROM section_schedules
                 WHERE id<>:id AND classroom_id=:classroom AND day_of_week=:day
                 AND start_time < :end AND end_time > :start LIMIT 1'
            );
            $statement->execute(['id' => $id, 'classroom' => $classroomId, 'day' => $day, 'start' => $start, 'end' => $end]);
            if ($statement->fetchColumn()) {
                throw new \RuntimeException('The classroom is already scheduled at that time.');
            }
        }
        $statement = $this->db->prepare(
            'UPDATE section_schedules SET section_id=:section,classroom_id=:classroom,day_of_week=:day,
             start_time=:start,end_time=:end WHERE id=:id'
        );
        $statement->execute([
            'id' => $id,
            'section' => $sectionId,
            'classroom' => $classroomId,
            'day' => $day,
            'start' => $start,
            'end' => $end,
        ]);
    }

    public function deleteSchedule(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM section_schedules WHERE id=:id');
        $statement->execute(['id' => $id]);
    }

    public function createFaculty(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO faculties(name,code,dean_user_id,status) VALUES(:name,:code,:dean,1)'
        );
        $statement->execute([
            'name' => $data['name'],
            'code' => strtoupper((string) $data['code']),
            'dean' => (int) ($data['dean_user_id'] ?: 0) ?: null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function createProgram(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO programs(faculty_id,department_id,name,code,degree_level,duration_years,status)
             VALUES(:faculty,:department,:name,:code,:degree,:duration,1)'
        );
        $statement->execute([
            'faculty' => $data['faculty_id'] ?: null,
            'department' => $data['department_id'] ?: null,
            'name' => $data['name'],
            'code' => strtoupper((string) $data['code']),
            'degree' => $data['degree_level'],
            'duration' => (int) $data['duration_years'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function createSection(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO course_sections(course_id,code,semester_id,capacity,status)
             VALUES(:course,:code,:semester,:capacity,1)'
        );
        $statement->execute([
            'course' => (int) $data['course_id'],
            'code' => strtoupper((string) $data['code']),
            'semester' => (int) $data['semester_id'],
            'capacity' => (int) $data['capacity'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function createAnnouncement(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO announcements(author_user_id,title,body,audience,course_id,published_at,expires_at)
             VALUES(:author,:title,:body,:audience,:course,:published,:expires)'
        );
        $statement->execute([
            'author' => (int) $data['author_user_id'],
            'title' => $data['title'],
            'body' => $data['body'],
            'audience' => $data['audience'],
            'course' => $data['course_id'] ?: null,
            'published' => $data['published_at'] ?: null,
            'expires' => $data['expires_at'] ?: null,
        ]);
        return (int) $this->db->lastInsertId();
    }
}
