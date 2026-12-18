<?php

$pageTitle = 'Grade corrections';
$pageDescription = 'Approve correction requests and preserve prior-grade history.';
require __DIR__ . '/../components/page_header.php';
?>
<section class="panel table-panel">
    <div class="table-wrap"><table class="premium-table"><thead><tr><th>Requester</th><th>Current</th><th>Requested</th><th>Reason</th><th></th></tr></thead><tbody>
    <?php foreach ($requests as $request): ?>
        <tr><td><?= htmlspecialchars($request['requester_name']) ?></td><td><?= htmlspecialchars($request['current_score']) ?></td><td><?= htmlspecialchars($request['requested_score']) ?></td><td><?= htmlspecialchars($request['reason']) ?></td>
        <td><form method="post" action="/grade-workflow/approve"><input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>"><input type="hidden" name="request_id" value="<?= (int)$request['id'] ?>"><button class="button small" type="submit">Approve</button></form></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
    <?php if ($requests === []): ?><div class="empty-state"><strong>No pending corrections</strong></div><?php endif; ?>
</section>
