<?php
$pageTitle = 'Change password';
$pageDescription = 'Use your current password to set a new one.';
require __DIR__ . '/../components/page_header.php';
?>
<form method="post" action="/password" class="panel form-grid" data-loading-form>
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
    <label><span>Current password <b class="required">*</b></span><input type="password" name="current_password" required></label>
    <label><span>New password <b class="required">*</b></span><input type="password" name="password" minlength="8" required></label>
    <label><span>Confirm new password <b class="required">*</b></span><input type="password" name="password_confirmation" minlength="8" required></label>
    <div class="form-actions full"><button type="submit" class="button primary"><?= ui_icon('lock') ?>Update password</button></div>
</form>
