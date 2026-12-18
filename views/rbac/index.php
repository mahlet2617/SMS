<?php

$pageTitle = 'Roles and permissions';
$pageDescription = 'Manage account role assignments and role permission grants.';
require __DIR__ . '/../components/page_header.php';
?>

<section class="dashboard-grid">
    <div class="panel">
        <div class="panel-heading"><div><h2>User role assignments</h2><p><?= count($users) ?> accounts</p></div></div>
        <div class="table-wrap"><table class="premium-table"><thead><tr><th>User</th><th>Email</th><th>Role</th><th>Change</th></tr></thead><tbody>
        <?php foreach ($users as $user): ?>
            <tr><td><?= htmlspecialchars($user['name']) ?></td><td><?= htmlspecialchars($user['email']) ?></td><td><?= htmlspecialchars($user['role']) ?></td>
            <td><form method="post" action="/rbac" class="inline-form">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
                <input type="hidden" name="action" value="assign_role">
                <input type="hidden" name="user_id" value="<?= (int)$user['id'] ?>">
                <select name="role_id" aria-label="Role"><?php foreach ($roles as $role): ?><option value="<?= (int)$role['id'] ?>" <?= (int)$role['id'] === (int)$user['role_id'] ? 'selected' : '' ?>><?= htmlspecialchars($role['name']) ?></option><?php endforeach; ?></select>
                <button class="button small" type="submit">Assign</button>
            </form>
            <form method="post" action="/rbac" class="inline-form">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
                <input type="hidden" name="action" value="set_account_status">
                <input type="hidden" name="user_id" value="<?= (int)$user['id'] ?>">
                <select name="status" aria-label="Account status">
                    <option value="1" <?= (int)$user['status'] === 1 ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= (int)$user['status'] === 0 ? 'selected' : '' ?>>Inactive</option>
                    <option value="-1" <?= (int)$user['status'] === -1 ? 'selected' : '' ?>>Suspended</option>
                </select>
                <input name="reason" placeholder="Reason">
                <button class="button small" type="submit">Update status</button>
            </form></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
    </div>

    <div class="panel">
        <div class="panel-heading"><div><h2>Role permissions</h2><p>Permission matrix</p></div></div>
        <div class="table-wrap"><table class="premium-table"><thead><tr><th>Role</th><th>Permission</th><th>Granted</th></tr></thead><tbody>
        <?php foreach ($roles as $role): ?>
            <?php foreach ($permissions as $permission): ?>
                <?php $enabled = in_array($permission['name'], $grants[(int)$role['id']] ?? [], true); ?>
                <tr><td><?= htmlspecialchars($role['name']) ?></td><td><?= htmlspecialchars($permission['name']) ?></td>
                <td><form method="post" action="/rbac">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(App\Core\Csrf::token()) ?>">
                    <input type="hidden" name="action" value="set_permission">
                    <input type="hidden" name="role_id" value="<?= (int)$role['id'] ?>">
                    <input type="hidden" name="permission_id" value="<?= (int)$permission['id'] ?>">
                    <input type="hidden" name="enabled" value="<?= $enabled ? 0 : 1 ?>">
                    <button class="button small <?= $enabled ? 'danger' : '' ?>" type="submit"><?= $enabled ? 'Revoke' : 'Grant' ?></button>
                </form></td></tr>
            <?php endforeach; ?>
        <?php endforeach; ?>
        </tbody></table></div>
    </div>
</section>
