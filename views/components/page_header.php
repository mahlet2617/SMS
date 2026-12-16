<?php

$pageTitle = $pageTitle ?? $title ?? 'Dashboard';
$pageDescription = $pageDescription ?? '';
?>
<div class="page-header">
    <div>
        <span class="eyebrow">University Suite</span>
        <h1><?= htmlspecialchars($pageTitle) ?></h1>
        <?php if ($pageDescription !== ''): ?><p><?= htmlspecialchars($pageDescription) ?></p><?php endif; ?>
    </div>
    <?php if (isset($pageAction)): ?><?= $pageAction ?><?php endif; ?>
</div>
