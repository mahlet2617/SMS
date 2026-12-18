<?php

$pageTitle = 'Announcements';
$pageDescription = 'Published university and course announcements.';
require __DIR__ . '/../components/page_header.php';
?>

<section class="dashboard-grid">
    <?php foreach ($announcements as $announcement): ?>
        <article class="panel" style="padding:20px">
            <div class="eyebrow"><?= htmlspecialchars($announcement['audience']) ?><?= $announcement['course_code'] ? ' · '.htmlspecialchars($announcement['course_code']) : '' ?></div>
            <h2><?= htmlspecialchars($announcement['title']) ?></h2>
            <p><?= nl2br(htmlspecialchars($announcement['body'])) ?></p>
            <small>By <?= htmlspecialchars($announcement['author_name']) ?></small>
        </article>
    <?php endforeach; ?>
</section>
<?php if ($announcements === []): ?><div class="empty-state"><strong>No announcements</strong><p>Published announcements will appear here.</p></div><?php endif; ?>
