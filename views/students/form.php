<?php
$pageTitle = $student === null ? 'Register student' : 'Edit student';
$pageDescription = $student === null ? 'Create a secure student account and academic record.' : 'Update academic and contact information.';
$pageAction = '<a class="button secondary" href="/students">' . ui_icon('arrow') . 'Back to students</a>';
require __DIR__ . '/../components/page_header.php';
?>
<form method="post" action="<?= $student === null ? '/students' : '/students/update' ?>" class="panel form-grid" data-loading-form>
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
    <?php if ($student !== null): ?><input type="hidden" name="id" value="<?= (int) $student['id'] ?>"><?php endif; ?>
    <label><span>Full name <b class="required">*</b></span><input name="name" value="<?= htmlspecialchars($student['name'] ?? '') ?>" required placeholder="Student full name"></label>
    <label><span>Student ID <b class="required">*</b></span><input name="student_id" value="<?= htmlspecialchars($student['student_id'] ?? '') ?>" required placeholder="e.g. UNI-2026-001"></label>
    <label><span>Email address <b class="required">*</b></span><input type="email" name="email" value="<?= htmlspecialchars($student['email'] ?? '') ?>" required placeholder="student@university.edu"></label>
    <label><span>Phone number</span><input name="phone" value="<?= htmlspecialchars($student['phone'] ?? '') ?>" placeholder="+1 555 000 0000"></label>
    <label><span>Department <b class="required">*</b></span><select name="department_id" required><option value="">Select department</option><?php foreach ($departments as $d): ?><option value="<?= (int) $d['id'] ?>" <?= (int) ($student['department_id'] ?? 0) === (int) $d['id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['name']) ?></option><?php endforeach; ?></select></label>
    <label><span>Study year <b class="required">*</b></span><input type="number" name="study_year" min="1" max="8" value="<?= htmlspecialchars($student['study_year'] ?? '') ?>" required></label>
    <label><span>Registration date <b class="required">*</b></span><input type="date" name="registration_date" value="<?= htmlspecialchars($student['registration_date'] ?? date('Y-m-d')) ?>" required></label>
    <?php if ($student === null): ?><label><span>Initial password <b class="required">*</b></span><input type="password" name="password" minlength="8" required placeholder="Minimum 8 characters"></label><?php endif; ?>
    <div class="form-actions full"><a class="button secondary" href="/students">Cancel</a><button class="button primary" type="submit"><?= $student === null ? 'Register student' : 'Save changes' ?></button></div>
</form>
