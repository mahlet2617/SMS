<?php

$trend = $stat['trend'] ?? null;
?>
<article class="stat-card">
    <div class="stat-card-top">
        <span class="stat-icon <?= htmlspecialchars($stat['tone'] ?? 'blue') ?>"><?= ui_icon($stat['icon'] ?? 'grid') ?></span>
        <?php if ($trend !== null): ?>
            <span class="trend <?= (float) $trend >= 0 ? 'positive' : 'negative' ?>">
                <?= (float) $trend >= 0 ? '↑' : '↓' ?> <?= number_format(abs((float) $trend),1) ?>%
            </span>
        <?php endif; ?>
    </div>
    <div>
        <strong><?= number_format((int) $stat['value']) ?></strong>
        <span><?= htmlspecialchars($stat['label']) ?></span>
        <?php if (!empty($stat['description'])): ?><small><?= htmlspecialchars($stat['description']) ?></small><?php endif; ?>
    </div>
</article>
