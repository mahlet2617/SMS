<?php
$pageTitle = 'Notifications';
$pageDescription = 'Academic updates and system messages.';
require __DIR__ . '/../components/page_header.php';
?>
<section class="panel notification-panel"><div class="panel-heading"><div><h2>Notification center</h2><p>Recent account and academic updates</p></div></div><ul class="notification-list">
<?php foreach ($notifications as $notification): ?><li><span><?= ui_icon('bell') ?></span><span><strong><?= htmlspecialchars($notification['title']) ?></strong><span><?= htmlspecialchars($notification['message']) ?></span><small><?= htmlspecialchars($notification['created_at']) ?></small></span><?php if ((int) $notification['is_read'] === 0): ?><form method="post" action="/notifications/read" class="inline-form"><input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>"><input type="hidden" name="id" value="<?= (int) $notification['id'] ?>"><button class="button small">Mark read</button></form><?php endif; ?></li><?php endforeach; ?>
</ul><?php if (count($notifications) === 0): ?><div class="empty-state"><span><?= ui_icon('bell') ?></span><strong>No notifications yet</strong><p>New academic updates will appear here.</p></div><?php endif; ?></section>
