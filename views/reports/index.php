<?php
$pageTitle = 'Academic Reports';
$pageDescription = 'Department statistics and printable academic records.';
$pageAction = in_array(App\Core\Session::get('role'), ['super_admin','admin'], true)
    ? '<a class="button primary" href="/reports/export">' . ui_icon('reports') . 'CSV</a><a class="button secondary" href="/reports/export/excel">' . ui_icon('reports') . 'Excel</a>'
    : '';
require __DIR__ . '/../components/page_header.php';
?>
<section class="panel table-panel"><div class="panel-heading"><div><h2>Department statistics</h2><p>Live totals for academic units</p></div></div><div class="table-wrap"><table class="premium-table" data-sortable><thead><tr><th data-sort>Department</th><th data-sort>Students</th><th data-sort>Instructors</th><th data-sort>Courses</th></tr></thead><tbody><?php foreach ($departmentStats as $row): ?><tr><td><strong><?= htmlspecialchars($row['name']) ?></strong></td><td><?= (int) $row['students'] ?></td><td><?= (int) $row['instructors'] ?></td><td><?= (int) $row['courses'] ?></td></tr><?php endforeach; ?></tbody></table></div></section>
<?php if (App\Core\Session::get('role') === 'admin'): ?>
<section class="panel"><div class="panel-heading"><div><h2>View student transcript</h2><p>Open a printable academic record by student ID</p></div></div><form method="get" action="/reports/transcript" class="toolbar"><label class="sr-only">Student ID<input name="student_id" required placeholder="Enter student ID"></label><button class="button primary" type="submit"><?= ui_icon('reports') ?>Open transcript</button></form></section>
<?php endif; ?>
