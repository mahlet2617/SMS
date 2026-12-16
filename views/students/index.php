<?php
$pageTitle = 'Students';
$pageDescription = 'Search, filter, and manage student records.';
$pageAction = '<a class="button primary" href="/students/create">' . ui_icon('plus') . 'Register student</a>';
require __DIR__ . '/../components/page_header.php';
?>
<form method="get" action="/students" class="toolbar panel">
    <input type="search" name="q" value="<?= htmlspecialchars($query) ?>" placeholder="Search name, email, or student ID">
    <select name="status"><option value="1" <?= $status === 1 ? 'selected' : '' ?>>Active</option><option value="0" <?= $status === 0 ? 'selected' : '' ?>>Inactive</option></select>
    <select name="department"><option value="0">All departments</option><?php foreach ($departments as $d): ?><option value="<?= (int) $d['id'] ?>" <?= $department === (int) $d['id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['name']) ?></option><?php endforeach; ?></select>
    <button class="button" type="submit">Apply filters</button>
</form>
<section class="panel table-panel">
<div class="panel-heading"><div><h2>Student records</h2><p><?= (int) $total ?> record<?= $total === 1 ? '' : 's' ?> found</p></div></div>
<div class="table-wrap">
<table class="premium-table" data-sortable><thead><tr><th data-sort>Student ID</th><th data-sort>Name</th><th data-sort>Email</th><th data-sort>Department</th><th data-sort>Study Year</th><th data-sort>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($students as $student): ?><tr><td><span class="mono"><?= htmlspecialchars($student['student_id']) ?></span></td><td><div class="person-cell"><?= ui_avatar($student['name']) ?><span><strong><?= htmlspecialchars($student['name']) ?></strong><small>Student account</small></span></div></td><td><?= htmlspecialchars($student['email']) ?></td><td><?= htmlspecialchars($student['department_name']) ?></td><td><?= (int) $student['study_year'] ?></td><td><span class="status <?= (int) $student['status'] === 0 ? 'inactive' : '' ?>"><?= (int) $student['status'] === 1 ? 'Active' : 'Inactive' ?></span></td><td><?= ui_action_menu([
    ['label' => 'Edit student', 'href' => '/students/edit?id=' . (int) $student['id']],
    ...((int) $student['status'] === 1 ? [['label' => 'Deactivate', 'form' => '/students/deactivate', 'fields' => ['id' => (int) $student['id']], 'confirm' => 'Deactivate this student? Academic history will be preserved.', 'tone' => 'danger']] : []),
]) ?></td></tr><?php endforeach; ?>
</tbody></table>
<?php if ($students === []): ?><div class="empty-state"><span><?= ui_icon('users') ?></span><strong>No student records found</strong><p>Try changing your filters or register a new student.</p></div><?php endif; ?>
</div>
</section>
<?php $pages = max(1,(int) ceil($total/$perPage)); if ($pages > 1): ?><div class="button-row no-print"><?php for ($i=1;$i<=min($pages,10);$i++): ?><a class="button <?= $i === $page ? 'primary' : '' ?>" href="/students?q=<?= urlencode($query) ?>&status=<?= $status ?>&department=<?= $department ?>&page=<?= $i ?>"><?= $i ?></a><?php endfor; ?></div><?php endif; ?>
