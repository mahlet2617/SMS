<?php

declare(strict_types=1);

use App\Controllers\AttendanceController;
use App\Controllers\AuditController;
use App\Controllers\AuthController;
use App\Controllers\CourseController;
use App\Controllers\DashboardController;
use App\Controllers\DepartmentController;
use App\Controllers\EnrollmentController;
use App\Controllers\GradeController;
use App\Controllers\InstructorController;
use App\Controllers\NotificationController;
use App\Controllers\PasswordController;
use App\Controllers\ReportController;
use App\Controllers\SettingsController;
use App\Controllers\StudentController;

$router->get('/', static function (): void {
    header('Location: /dashboard');
    exit;
});
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/password/forgot', [PasswordController::class, 'forgotForm']);
$router->post('/password/forgot', [PasswordController::class, 'forgot']);
$router->get('/password/reset', [PasswordController::class, 'resetForm']);
$router->post('/password/reset', [PasswordController::class, 'reset']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/dashboard', [DashboardController::class, 'index']);
$router->get('/password', [PasswordController::class, 'form']);
$router->post('/password', [PasswordController::class, 'update']);

$router->get('/students', [StudentController::class, 'index']);
$router->get('/students/create', [StudentController::class, 'create']);
$router->get('/students/edit', [StudentController::class, 'edit']);
$router->post('/students', [StudentController::class, 'store']);
$router->post('/students/update', [StudentController::class, 'update']);
$router->post('/students/deactivate', [StudentController::class, 'deactivate']);

$router->get('/departments', [DepartmentController::class, 'index']);
$router->get('/departments/create', [DepartmentController::class, 'create']);
$router->get('/departments/edit', [DepartmentController::class, 'edit']);
$router->post('/departments', [DepartmentController::class, 'store']);
$router->post('/departments/update', [DepartmentController::class, 'update']);
$router->post('/departments/deactivate', [DepartmentController::class, 'deactivate']);

$router->get('/instructors', [InstructorController::class, 'index']);
$router->get('/instructors/create', [InstructorController::class, 'create']);
$router->get('/instructors/edit', [InstructorController::class, 'edit']);
$router->post('/instructors', [InstructorController::class, 'store']);
$router->post('/instructors/update', [InstructorController::class, 'update']);

$router->get('/courses', [CourseController::class, 'index']);
$router->get('/courses/create', [CourseController::class, 'create']);
$router->get('/courses/edit', [CourseController::class, 'edit']);
$router->post('/courses', [CourseController::class, 'store']);
$router->post('/courses/update', [CourseController::class, 'update']);
$router->post('/courses/deactivate', [CourseController::class, 'deactivate']);
$router->post('/enrollments', [EnrollmentController::class, 'enroll']);
$router->get('/enrollments', [EnrollmentController::class, 'index']);
$router->post('/enrollments/cancel', [EnrollmentController::class, 'cancel']);

$router->get('/grades', [GradeController::class, 'index']);
$router->post('/grades', [GradeController::class, 'save']);
$router->get('/attendance', [AttendanceController::class, 'index']);
$router->post('/attendance', [AttendanceController::class, 'save']);

$router->get('/notifications', [NotificationController::class, 'index']);
$router->post('/notifications/read', [NotificationController::class, 'read']);
$router->get('/reports', [ReportController::class, 'index']);
$router->get('/reports/transcript', [ReportController::class, 'transcript']);
$router->get('/reports/export', [ReportController::class, 'export']);
$router->get('/audit', [AuditController::class, 'index']);
$router->get('/settings', [SettingsController::class, 'index']);
$router->post('/settings', [SettingsController::class, 'update']);
