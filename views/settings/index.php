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

<section class="panel table-panel" style="margin-top:20px">
    <div class="panel-heading"><div><h2>Grading policy</h2><p>Existing grading rules used for course final grades and GPA.</p></div></div>
    <form method="post" action="/settings" class="table-wrap">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
        <input type="hidden" name="action" value="grading_rules">
        <table class="premium-table"><thead><tr><th>Name</th><th>Minimum</th><th>Maximum</th><th>Letter</th><th>Points</th><th>Active</th></tr></thead><tbody>
        <?php foreach ($gradingRules as $rule): ?>
            <tr>
                <td><input name="rules[<?= (int)$rule['id'] ?>][name]" value="<?= htmlspecialchars($rule['name']) ?>"></td>
                <td><input name="rules[<?= (int)$rule['id'] ?>][min_score]" type="number" step="0.01" value="<?= htmlspecialchars($rule['min_score']) ?>"></td>
                <td><input name="rules[<?= (int)$rule['id'] ?>][max_score]" type="number" step="0.01" value="<?= htmlspecialchars($rule['max_score']) ?>"></td>
                <td><input name="rules[<?= (int)$rule['id'] ?>][letter]" value="<?= htmlspecialchars($rule['letter']) ?>" maxlength="3"></td>
                <td><input name="rules[<?= (int)$rule['id'] ?>][grade_points]" type="number" step="0.01" value="<?= htmlspecialchars($rule['grade_points']) ?>"></td>
                <td><select name="rules[<?= (int)$rule['id'] ?>][status]"><option value="1" <?= (int)$rule['status'] === 1 ? 'selected' : '' ?>>Yes</option><option value="0" <?= (int)$rule['status'] === 0 ? 'selected' : '' ?>>No</option></select></td>
            </tr>
        <?php endforeach; ?>
        </tbody></table>
        <div class="form-actions" style="padding:20px"><button class="button primary" type="submit">Save grading policy</button></div>
    </form>
</section>
