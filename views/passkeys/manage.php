<?php
$pageTitle = 'Passkeys';
$pageDescription = 'Register and remove passwordless passkeys for this account.';
require __DIR__ . '/../components/page_header.php';
?>
<section class="panel" style="padding:20px">
    <button id="passkey-register" class="button primary" type="button">Register passkey</button>
    <input id="passkey-device-name" type="text" value="My passkey" aria-label="Passkey name" style="margin-left:8px">
    <div id="passkey-status" role="status" style="margin-top:12px"></div>
</section>
<section class="panel table-panel" style="margin-top:20px">
    <div class="panel-heading"><div><h2>Registered passkeys</h2></div></div>
    <div class="table-wrap"><table class="premium-table"><thead><tr><th>Name</th><th>Created</th><th>Last used</th><th></th></tr></thead><tbody>
    <?php foreach ($passkeys as $passkey): ?>
        <tr><td><?= htmlspecialchars($passkey['device_name']) ?></td><td><?= htmlspecialchars($passkey['created_at']) ?></td><td><?= htmlspecialchars($passkey['last_used_at'] ?? 'Never') ?></td>
        <td><form method="post" action="/passkeys/delete"><input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>"><input type="hidden" name="id" value="<?= (int)$passkey['id'] ?>"><button class="button small danger" type="submit">Remove</button></form></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>
<script>window.SMS_CSRF_TOKEN=<?= json_encode(App\Core\Csrf::token(), JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;</script>
