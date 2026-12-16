<?php

$visualTitle = $visualTitle ?? 'Build a smarter university experience.';
$visualLead = $visualLead ?? 'Manage students, faculty, courses, and academic performance from one secure workspace.';
?>
<section class="auth-visual">
    <div class="auth-brand"><span>U</span><div><strong>Univa</strong><small>University Suite</small></div></div>
    <div class="visual-copy">
        <span class="eyebrow light">Academic intelligence, unified</span>
        <h1><?= htmlspecialchars($visualTitle) ?></h1>
        <p><?= htmlspecialchars($visualLead) ?></p>
    </div>
    <div class="campus-art"><img src="/assets/images/campus-illustration.svg" alt="Modern university campus illustration"></div>
    <div class="visual-trust"><span><?= ui_icon('check') ?>Secure access</span><span><?= ui_icon('check') ?>Role-based workspace</span><span><?= ui_icon('check') ?>Live academic data</span></div>
</section>
