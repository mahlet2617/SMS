<?php
$pageTitle = $department === null ? 'Add department' : 'Edit department';
$pageDescription = $department === null ? 'Create an academic unit with a unique code.' : 'Update department information and code.';
$pageAction = '<a class="button secondary" href="/departments">' . ui_icon('arrow') . 'Back to departments</a>';
require __DIR__ . '/../components/page_header.php';
?>
<form method="post" action="<?= $department === null ? '/departments' : '/departments/update' ?>" class="panel form-grid" data-loading-form>
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
    <?php if ($department !== null): ?><input type="hidden" name="id" value="<?= (int) $department['id'] ?>"><?php endif; ?>
    <label><span>Department name <b class="required">*</b></span><input name="name" value="<?= htmlspecialchars($department['name'] ?? '') ?>" required placeholder="Department name"></label>
    <label><span>Department code <b class="required">*</b></span><input name="code" maxlength="20" value="<?= htmlspecialchars($department['code'] ?? '') ?>" required placeholder="e.g. CS"></label>
    <label class="full"><span>Description</span><textarea name="description" rows="4" placeholder="Describe the academic unit"><?= htmlspecialchars($department['description'] ?? '') ?></textarea></label>
    <div class="form-actions full"><a class="button secondary" href="/departments">Cancel</a><button class="button primary" type="submit"><?= $department === null ? 'Create department' : 'Save changes' ?></button></div>
</form>
