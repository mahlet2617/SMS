<?php

$pageTitle = 'Dashboard';
$pageDescription = 'A live overview of university operations and academic performance.';
$role = App\Core\Session::get('role');
$pageAction = in_array($role, ['super_admin','registrar','admin'], true)
    ? '<div class="page-actions"><button class="button secondary" type="button" data-modal-target="quick-add-student">' . ui_icon('plus') . 'Add student</button><a class="button primary" href="/courses/create">' . ui_icon('plus') . 'Create course</a></div>'
    : '';
require __DIR__ . '/../components/page_header.php';

$cards = [
    ['label' => 'Total Students', 'value' => $stats['students'], 'icon' => 'users', 'tone' => 'blue', 'description' => 'Across all departments', 'trend' => $stats['trends']['students']],
    ['label' => 'Total Instructors', 'value' => $stats['instructors'], 'icon' => 'user', 'tone' => 'cyan', 'description' => 'Active faculty members', 'trend' => $stats['trends']['instructors']],
    ['label' => 'Total Courses', 'value' => $stats['courses'], 'icon' => 'book', 'tone' => 'purple', 'description' => 'Current academic catalog', 'trend' => $stats['trends']['courses']],
    ['label' => 'Departments', 'value' => $stats['departments'], 'icon' => 'building', 'tone' => 'amber', 'description' => 'Academic units', 'trend' => $stats['trends']['departments']],
];
?>
<div class="stat-grid">
    <?php foreach ($cards as $stat): ?>
        <?php require __DIR__ . '/../components/stat_card.php'; ?>
    <?php endforeach; ?>
</div>

<div class="dashboard-grid">
    <section class="panel chart-panel">
        <div class="panel-heading">
            <div><h2>Enrollment statistics</h2><p>Approved and pending enrollments over the last 12 months</p></div>
            <span class="live-badge"><i></i>Live data</span>
        </div>
        <canvas class="data-chart" data-chart="line"
            data-labels="<?= htmlspecialchars(json_encode($stats['enrollment_trend']['labels'], JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8') ?>"
            data-values="<?= htmlspecialchars(json_encode($stats['enrollment_trend']['values']), ENT_QUOTES, 'UTF-8') ?>"
            aria-label="Enrollment trend chart"></canvas>
    </section>
    <section class="panel chart-panel">
        <div class="panel-heading">
            <div><h2>Student distribution</h2><p>Students by department</p></div>
        </div>
        <canvas class="data-chart" data-chart="doughnut"
            data-labels="<?= htmlspecialchars(json_encode(array_column($stats['student_distribution'],'name'), JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8') ?>"
            data-values="<?= htmlspecialchars(json_encode(array_map('intval', array_column($stats['student_distribution'],'total'))), ENT_QUOTES, 'UTF-8') ?>"
            aria-label="Student distribution chart"></canvas>
        <div class="chart-legend">
            <?php foreach ($stats['student_distribution'] as $item): ?>
                <span><i></i><?= htmlspecialchars($item['name']) ?> <b><?= (int) $item['total'] ?></b></span>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<div class="dashboard-grid dashboard-grid-bottom">
    <section class="panel table-panel">
        <div class="panel-heading">
            <div><h2>Recent registrations</h2><p>Newest student accounts</p></div>
            <a href="/students" class="text-link">View all <?= ui_icon('arrow') ?></a>
        </div>
        <div class="table-wrap">
            <table class="premium-table">
                <thead><tr><th>Student</th><th>Student ID</th><th>Department</th><th>Registered</th></tr></thead>
                <tbody>
                <?php foreach ($stats['recent_registrations'] as $student): ?>
                    <tr>
                        <td><div class="person-cell"><?= ui_avatar($student['name']) ?><span><strong><?= htmlspecialchars($student['name']) ?></strong><small><?= htmlspecialchars($student['email']) ?></small></span></div></td>
                        <td><span class="mono"><?= htmlspecialchars($student['student_id']) ?></span></td>
                        <td><?= htmlspecialchars($student['department_name']) ?></td>
                        <td><?= htmlspecialchars(date('M j, Y', strtotime($student['registration_date']))) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if ($stats['recent_registrations'] === []): ?><div class="empty-state"><span><?= ui_icon('users') ?></span><strong>No registrations yet</strong><p>New student accounts will appear here.</p></div><?php endif; ?>
        </div>
    </section>
    <section class="panel activity-panel">
        <div class="panel-heading"><div><h2>Recent activity</h2><p>Latest system events</p></div><a href="/audit" class="text-link">Audit log <?= ui_icon('arrow') ?></a></div>
        <div class="activity-list">
            <?php foreach ($stats['recent_activity'] as $activity): ?>
                <div class="activity-item">
                    <span class="activity-icon"><?= ui_icon('check') ?></span>
                    <span><strong><?= htmlspecialchars(ucwords(str_replace('_',' ', $activity['action']))) ?></strong><small><?= htmlspecialchars($activity['description']) ?></small><time><?= htmlspecialchars(date('M j, g:i A', strtotime($activity['created_at']))) ?></time></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<?php if (in_array($role,['super_admin','registrar','admin'],true)): ?>
<section class="quick-actions panel">
    <div><h2>Quick actions</h2><p>Common university administration tasks</p></div>
    <div>
        <button class="quick-action" type="button" data-modal-target="quick-add-student"><span><?= ui_icon('users') ?></span><b>Add student</b><small>Register a new account</small></button>
        <a class="quick-action" href="/instructors/create"><span><?= ui_icon('user') ?></span><b>Add instructor</b><small>Create faculty account</small></a>
        <a class="quick-action" href="/departments/create"><span><?= ui_icon('building') ?></span><b>New department</b><small>Configure an academic unit</small></a>
        <a class="quick-action" href="/reports"><span><?= ui_icon('reports') ?></span><b>View reports</b><small>Analyze university data</small></a>
    </div>
</section>

<div class="modal" id="quick-add-student" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="quick-add-title">
    <div class="modal-backdrop" data-modal-close></div>
    <section class="modal-card">
        <header><div><span class="eyebrow">Student management</span><h2 id="quick-add-title">Register a student</h2></div><button type="button" class="icon-button" data-modal-close aria-label="Close"><?= ui_icon('close') ?></button></header>
        <form method="post" action="/students" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
            <label><span>Full name</span><input name="name" required placeholder="Student full name"></label>
            <label><span>Student ID</span><input name="student_id" required placeholder="e.g. UNI-2026-001"></label>
            <label><span>Email address</span><input type="email" name="email" required placeholder="student@university.edu"></label>
            <label><span>Phone number</span><input name="phone" placeholder="+1 555 000 0000"></label>
            <label><span>Department</span><select name="department_id" required><option value="">Select department</option><?php foreach ($stats['department_options'] as $department): ?><option value="<?= (int) $department['id'] ?>"><?= htmlspecialchars($department['name']) ?></option><?php endforeach; ?></select></label>
            <label><span>Study year</span><input type="number" name="study_year" min="1" max="8" required></label>
            <label><span>Registration date</span><input type="date" name="registration_date" value="<?= date('Y-m-d') ?>" required></label>
            <label><span>Initial password</span><input type="password" name="password" minlength="8" required></label>
            <div class="form-actions full"><button type="button" class="button secondary" data-modal-close>Cancel</button><button type="submit" class="button primary">Register student</button></div>
        </form>
    </section>
</div>
<?php endif; ?>
