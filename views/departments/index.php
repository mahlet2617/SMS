<?php
$pageTitle = 'Departments';
$pageDescription = 'Manage academic departments and statistics.';
$pageAction = '<a class="button primary" href="/departments/create">' . ui_icon('plus') . 'Add department</a>';
require __DIR__ . '/../components/page_header.php';
?>
<section class="panel table-panel"><div class="panel-heading"><div><h2>Department directory</h2><p><?= count($departments) ?> academic unit<?= count($departments) === 1 ? '' : 's' ?></p></div></div><div class="table-wrap"><table class="premium-table" data-sortable><thead><tr><th data-sort>Code</th><th data-sort>Name</th><th data-sort>Description</th><th data-sort>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($departments as $department): ?><tr><td><?= htmlspecialchars($department['code']) ?></td><td><?= htmlspecialchars($department['name']) ?></td><td><?= htmlspecialchars($department['description'] ?? '') ?></td><td><?= (int) $department['status'] === 1 ? 'Active' : 'Inactive' ?></td><td><?= ui_action_menu([
    ['label' => 'Edit department', 'href' => '/departments/edit?id=' . (int) $department['id']],
    ...((int) $department['status'] === 1 ? [['label' => 'Deactivate', 'form' => '/departments/deactivate', 'fields' => ['id' => (int) $department['id']], 'confirm' => 'Deactivate this department?', 'tone' => 'danger']] : []),
]) ?></td></tr><?php endforeach; ?>
</tbody></table></div></section>
<section class="panel table-panel"><div class="panel-heading"><div><h2>Department statistics</h2><p>Live academic capacity and enrollment totals</p></div></div><div class="table-wrap"><table class="premium-table" data-sortable><thead><tr><th data-sort>Department</th><th data-sort>Students</th><th data-sort>Instructors</th><th data-sort>Courses</th></tr></thead><tbody><?php foreach ($stats as $row): ?><tr><td><strong><?= htmlspecialchars($row['name']) ?></strong></td><td><?= (int) $row['students'] ?></td><td><?= (int) $row['instructors'] ?></td><td><?= (int) $row['courses'] ?></td></tr><?php endforeach; ?></tbody></table></div></section>
