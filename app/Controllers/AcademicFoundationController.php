<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Academic;
use App\Models\AcademicFoundation;
use App\Models\Course;
use App\Models\Department;

final class AcademicFoundationController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission(['faculties.manage','programs.manage','sections.manage','announcements.manage']);
        $model = new AcademicFoundation();
        $this->view('academic/index', [
            'title' => 'Academic foundation',
            'faculties' => $model->faculties(),
            'programs' => $model->programs(),
            'sections' => $model->sections(),
            'announcements' => $model->announcements(),
            'departments' => (new Department())->all(),
            'courses' => (new Course())->all(),
            'semesters' => (new Academic())->semesters(),
            'prerequisites' => $model->prerequisites(),
            'classrooms' => $model->classrooms(),
            'schedules' => $model->schedules(),
        ]);
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->csrf();
        $model = new AcademicFoundation();
        $type = (string) ($_POST['type'] ?? '');
        try {
            if ($type === 'faculty') {
                $this->requirePermission('faculties.manage');
                $model->createFaculty([
                    'name' => trim((string) ($_POST['name'] ?? '')),
                    'code' => trim((string) ($_POST['code'] ?? '')),
                    'dean_user_id' => (int) ($_POST['dean_user_id'] ?? 0),
                ]);
            } elseif ($type === 'program') {
                $this->requirePermission('programs.manage');
                $model->createProgram([
                    'faculty_id' => (int) ($_POST['faculty_id'] ?? 0),
                    'department_id' => (int) ($_POST['department_id'] ?? 0),
                    'name' => trim((string) ($_POST['name'] ?? '')),
                    'code' => trim((string) ($_POST['code'] ?? '')),
                    'degree_level' => trim((string) ($_POST['degree_level'] ?? 'bachelor')),
                    'duration_years' => (int) ($_POST['duration_years'] ?? 4),
                ]);
            } elseif ($type === 'section') {
                $this->requirePermission('sections.manage');
                $model->createSection([
                    'course_id' => (int) ($_POST['course_id'] ?? 0),
                    'code' => trim((string) ($_POST['code'] ?? '')),
                    'semester_id' => (int) ($_POST['semester_id'] ?? 0),
                    'capacity' => (int) ($_POST['capacity'] ?? 40),
                ]);
            } elseif ($type === 'announcement') {
                $this->requirePermission('announcements.manage');
                $model->createAnnouncement([
                    'author_user_id' => (int) Session::get('user_id'),
                    'title' => trim((string) ($_POST['title'] ?? '')),
                    'body' => trim((string) ($_POST['body'] ?? '')),
                    'audience' => trim((string) ($_POST['audience'] ?? 'all')),
                    'course_id' => (int) ($_POST['course_id'] ?? 0),
                    'published_at' => trim((string) ($_POST['published_at'] ?? '')) ?: null,
                    'expires_at' => trim((string) ($_POST['expires_at'] ?? '')) ?: null,
                ]);
            } elseif ($type === 'prerequisite') {
                $this->requirePermission('courses.update');
                $model->addPrerequisiteSafe((int) ($_POST['course_id'] ?? 0), (int) ($_POST['prerequisite_course_id'] ?? 0));
            } elseif ($type === 'prerequisite_remove') {
                $this->requirePermission('courses.update');
                $model->removePrerequisite((int) ($_POST['course_id'] ?? 0), (int) ($_POST['prerequisite_course_id'] ?? 0));
            } elseif ($type === 'classroom') {
                $this->requirePermission('schedules.manage');
                $model->createClassroom([
                    'name' => trim((string) ($_POST['name'] ?? '')),
                    'building' => trim((string) ($_POST['building'] ?? '')),
                    'capacity' => (int) ($_POST['capacity'] ?? 30),
                ]);
            } elseif ($type === 'classroom_update') {
                $this->requirePermission('schedules.manage');
                $model->updateClassroom((int) ($_POST['id'] ?? 0), [
                    'name' => trim((string) ($_POST['name'] ?? '')),
                    'building' => trim((string) ($_POST['building'] ?? '')),
                    'capacity' => (int) ($_POST['capacity'] ?? 30),
                ]);
            } elseif ($type === 'classroom_delete') {
                $this->requirePermission('schedules.manage');
                $model->deleteClassroom((int) ($_POST['id'] ?? 0));
            } elseif ($type === 'schedule') {
                $this->requirePermission('schedules.manage');
                $model->createSchedule([
                    'section_id' => (int) ($_POST['section_id'] ?? 0),
                    'classroom_id' => (int) ($_POST['classroom_id'] ?? 0),
                    'day_of_week' => (int) ($_POST['day_of_week'] ?? 0),
                    'start_time' => trim((string) ($_POST['start_time'] ?? '')),
                    'end_time' => trim((string) ($_POST['end_time'] ?? '')),
                ]);
            } elseif ($type === 'schedule_update') {
                $this->requirePermission('schedules.manage');
                $model->updateSchedule((int) ($_POST['id'] ?? 0), [
                    'section_id' => (int) ($_POST['section_id'] ?? 0),
                    'classroom_id' => (int) ($_POST['classroom_id'] ?? 0),
                    'day_of_week' => (int) ($_POST['day_of_week'] ?? 0),
                    'start_time' => trim((string) ($_POST['start_time'] ?? '')),
                    'end_time' => trim((string) ($_POST['end_time'] ?? '')),
                ]);
            } elseif ($type === 'schedule_delete') {
                $this->requirePermission('schedules.manage');
                $model->deleteSchedule((int) ($_POST['id'] ?? 0));
            } else {
                Session::flash('error', 'Unknown academic item.');
                $this->redirect('/academic');
            }
            Session::flash('success', 'Academic record saved.');
        } catch (\Throwable $exception) {
            Session::flash('error', $exception->getMessage());
        }
        $this->redirect('/academic');
    }
}
