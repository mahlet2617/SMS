<?php
$pageTitle = 'Audit Logs';
$pageDescription = 'Security-sensitive system activity.';
require __DIR__ . '/../components/page_header.php';
?>
<section class="panel table-panel"><div class="panel-heading"><div><h2>System activity</h2><p>Most recent security and academic events</p></div></div><div class="table-wrap"><table class="premium-table" data-sortable><thead><tr><th data-sort>Time</th><th data-sort>User</th><th data-sort>Action</th><th data-sort>Description</th><th data-sort>IP</th></tr></thead><tbody>
<?php foreach ($logs as $log): ?><tr><td><?= htmlspecialchars($log['created_at']) ?></td><td><?= htmlspecialchars($log['name'] ?? 'System') ?></td><td><?= htmlspecialchars($log['action']) ?></td><td><?= htmlspecialchars($log['description']) ?></td><td><?= htmlspecialchars($log['ip_address'] ?? '') ?></td></tr><?php endforeach; ?>
</tbody></table><?php if ($logs === []): ?><div class="empty-state"><span><?= ui_icon('reports') ?></span><strong>No audit events</strong><p>System activity will appear here.</p></div><?php endif; ?></div></section>
