<?php
$pageTitle = 'System settings';
$pageDescription = 'Configure application-wide values.';
require __DIR__ . '/../components/page_header.php';
?>
<form method="post" action="/settings" class="panel form-grid" data-loading-form>
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
    <?php foreach ($settings as $setting): ?>
        <label><span><?= htmlspecialchars(str_replace('_',' ',ucwords($setting['setting_key'],'_'))) ?></span><input name="settings[<?= htmlspecialchars($setting['setting_key']) ?>]" value="<?= htmlspecialchars($setting['setting_value']) ?>"></label>
    <?php endforeach; ?>
    <div class="form-actions full"><button class="button primary" type="submit"><?= ui_icon('check') ?>Save settings</button></div>
</form>
