<?php
$pageTitle = 'Instructors';
$pageDescription = 'Manage faculty accounts and department assignments.';
$pageAction = '<a class="button primary" href="/instructors/create">' . ui_icon('plus') . 'Add instructor</a>';
require __DIR__ . '/../components/page_header.php';
?>
<section class="panel table-panel">
<div class="panel-heading"><div><h2>Faculty records</h2><p><?= count($instructors) ?> instructor<?= count($instructors) === 1 ? '' : 's' ?> in the directory</p></div></div>
<div class="table-wrap"><table class="premium-table" data-sortable><thead><tr><th data-sort>Employee ID</th><th data-sort>Name</th><th data-sort>Email</th><th data-sort>Department</th><th data-sort>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($instructors as $instructor): ?><tr><td><span class="mono"><?= htmlspecialchars($instructor['employee_id']) ?></span></td><td><div class="person-cell"><?= ui_avatar($instructor['name']) ?><span><strong><?= htmlspecialchars($instructor['name']) ?></strong><small>Faculty account</small></span></div></td><td><?= htmlspecialchars($instructor['email']) ?></td><td><?= htmlspecialchars($instructor['department_name']) ?></td><td><span class="status <?= (int) $instructor['status'] === 0 ? 'inactive' : '' ?>"><?= (int) $instructor['status'] === 1 ? 'Active' : 'Inactive' ?></span></td><td><?= ui_action_menu([['label' => 'Edit instructor', 'href' => '/instructors/edit?id=' . (int) $instructor['id']]]) ?></td></tr><?php endforeach; ?>
</tbody></table>
<?php if ($instructors === []): ?><div class="empty-state"><span><?= ui_icon('user') ?></span><strong>No instructors found</strong><p>Add an instructor to build your faculty directory.</p></div><?php endif; ?>
</div></section>
