<?php
$pageTitle = $instructor === null ? 'Add instructor' : 'Edit instructor';
$pageDescription = $instructor === null ? 'Create an instructor account and department assignment.' : 'Update faculty account and department details.';
$pageAction = '<a class="button secondary" href="/instructors">' . ui_icon('arrow') . 'Back to instructors</a>';
require __DIR__ . '/../components/page_header.php';
?>
<form method="post" action="<?= $instructor === null ? '/instructors' : '/instructors/update' ?>" class="panel form-grid" data-loading-form>
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
    <?php if ($instructor !== null): ?><input type="hidden" name="id" value="<?= (int) $instructor['id'] ?>"><?php endif; ?>
    <label><span>Full name <b class="required">*</b></span><input name="name" value="<?= htmlspecialchars($instructor['name'] ?? '') ?>" required placeholder="Faculty full name"></label>
    <label><span>Email address <b class="required">*</b></span><input type="email" name="email" value="<?= htmlspecialchars($instructor['email'] ?? '') ?>" required placeholder="faculty@university.edu"></label>
    <label><span>Employee ID <b class="required">*</b></span><input name="employee_id" value="<?= htmlspecialchars($instructor['employee_id'] ?? '') ?>" <?= $instructor === null ? 'required' : 'readonly' ?> placeholder="e.g. FAC-2026-001"></label>
    <label><span>Phone number</span><input name="phone" value="<?= htmlspecialchars($instructor['phone'] ?? '') ?>" placeholder="+1 555 000 0000"></label>
    <label><span>Department <b class="required">*</b></span><select name="department_id" required><option value="">Select department</option><?php foreach ($departments as $d): ?><option value="<?= (int) $d['id'] ?>" <?= (int) ($instructor['department_id'] ?? 0) === (int) $d['id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['name']) ?></option><?php endforeach; ?></select></label>
    <?php if ($instructor === null): ?><label><span>Initial password <b class="required">*</b></span><input type="password" name="password" minlength="8" required placeholder="Minimum 8 characters"></label><?php endif; ?>
    <div class="form-actions full"><a class="button secondary" href="/instructors">Cancel</a><button class="button primary" type="submit"><?= $instructor === null ? 'Add instructor' : 'Save changes' ?></button></div>
</form>
