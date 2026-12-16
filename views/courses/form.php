<?php
$pageTitle = $course === null ? 'Create course' : 'Edit course';
$pageDescription = 'Configure course capacity, department, semester, and instructor.';
$pageAction = '<a class="button secondary" href="/courses">' . ui_icon('arrow') . 'Back to courses</a>';
require __DIR__ . '/../components/page_header.php';
?>
<form method="post" action="<?= $course === null ? '/courses' : '/courses/update' ?>" class="panel form-grid" data-loading-form>
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
    <?php if ($course !== null): ?><input type="hidden" name="id" value="<?= (int) $course['id'] ?>"><?php endif; ?>
    <label><span>Course code <b class="required">*</b></span><input name="code" value="<?= htmlspecialchars($course['code'] ?? '') ?>" required placeholder="e.g. CS-101"></label>
    <label><span>Course name <b class="required">*</b></span><input name="name" value="<?= htmlspecialchars($course['name'] ?? '') ?>" required placeholder="Course title"></label>
    <label><span>Department <b class="required">*</b></span><select name="department_id" required><option value="">Select department</option><?php foreach ($departments as $d): ?><option value="<?= (int) $d['id'] ?>" <?= (int) ($course['department_id'] ?? 0) === (int) $d['id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['name']) ?></option><?php endforeach; ?></select></label>
    <label><span>Semester <b class="required">*</b></span><select name="semester_id" required><option value="">Select semester</option><?php foreach ($semesters as $s): ?><option value="<?= (int) $s['id'] ?>" <?= (int) ($course['semester_id'] ?? 0) === (int) $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['academic_year_name'] . ' · ' . $s['name']) ?></option><?php endforeach; ?></select></label>
    <label><span>Credit hours <b class="required">*</b></span><input type="number" name="credit_hours" min="1" max="10" value="<?= htmlspecialchars($course['credit_hours'] ?? '') ?>" required></label>
    <label><span>Maximum capacity <b class="required">*</b></span><input type="number" name="capacity" min="1" value="<?= htmlspecialchars($course['capacity'] ?? '40') ?>" required></label>
    <label><span>Assigned instructor</span><select name="instructor_id"><option value="">Unassigned</option><?php foreach ($instructors as $i): ?><option value="<?= (int) $i['id'] ?>" <?= $assignedInstructorId === (int) $i['id'] ? 'selected' : '' ?>><?= htmlspecialchars($i['name']) ?></option><?php endforeach; ?></select></label>
    <label class="full"><span>Description</span><textarea name="description" rows="4" placeholder="Course description"><?= htmlspecialchars($course['description'] ?? '') ?></textarea></label>
    <div class="form-actions full"><a class="button secondary" href="/courses">Cancel</a><button class="button primary" type="submit"><?= $course === null ? 'Create course' : 'Save changes' ?></button></div>
</form>
