<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use PDO;
use App\Core\Database;
use App\Models\Audit;

final class RbacController extends Controller
{
    private function db(): PDO
    {
        $config = require __DIR__ . '/../Config/config.php';
        return Database::connection($config['db']);
    }

    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission(['roles.manage','permissions.manage','users.manage']);
        $db = $this->db();
        $users = $db->query(
            'SELECT u.id,u.name,u.email,u.status,r.id AS role_id,r.name AS role
             FROM users u JOIN roles r ON r.id=u.role_id ORDER BY u.name'
        )->fetchAll();
        $roles = $db->query('SELECT * FROM roles ORDER BY name')->fetchAll();
        $permissions = $db->query('SELECT * FROM permissions ORDER BY name')->fetchAll();
        $grants = [];
        foreach ($db->query(
            'SELECT rp.role_id,p.name FROM role_permissions rp JOIN permissions p ON p.id=rp.permission_id'
        )->fetchAll() as $grant) {
            $grants[(int) $grant['role_id']][] = $grant['name'];
        }
        $this->view('rbac/index', [
            'title' => 'Roles and permissions',
            'users' => $users,
            'roles' => $roles,
            'permissions' => $permissions,
            'grants' => $grants,
        ]);
    }

    public function update(): void
    {
        $this->requireAuth();
        $this->requirePermission(['roles.manage','permissions.manage','users.manage']);
        $this->csrf();
        $action = (string) ($_POST['action'] ?? '');
        $db = $this->db();
        try {
            if ($action === 'assign_role') {
                $this->requirePermission('users.manage');
                $db->beginTransaction();
                $statement = $db->prepare('UPDATE users SET role_id=:role WHERE id=:user');
                $statement->execute(['role' => (int) $_POST['role_id'], 'user' => (int) $_POST['user_id']]);
                $db->commit();
                (new Audit())->log((int) Session::get('user_id'), 'role_changed', 'Changed assigned role for user #' . (int) $_POST['user_id']);
            } elseif ($action === 'set_account_status') {
                $this->requirePermission('users.manage');
                $db->beginTransaction();
                $userId = (int) $_POST['user_id'];
                $newStatus = (int) $_POST['status'];
                if (!in_array($newStatus, [-1,0,1], true)) {
                    throw new \RuntimeException('Invalid account status.');
                }
                $old = $db->prepare('SELECT status FROM users WHERE id=:id');
                $old->execute(['id' => $userId]);
                $oldStatus = (int) $old->fetchColumn();
                $statement = $db->prepare(
                    'UPDATE users SET status=:status,suspended_reason=:reason WHERE id=:id'
                );
                $statement->execute([
                    'status' => $newStatus,
                    'reason' => $newStatus === 1 ? null : trim((string) ($_POST['reason'] ?? '')),
                    'id' => $userId,
                ]);
                $history = $db->prepare(
                    'INSERT INTO account_status_history(user_id,changed_by,old_status,new_status,reason)
                     VALUES(:user,:changed,:old,:new,:reason)'
                );
                $history->execute([
                    'user' => $userId,
                    'changed' => (int) Session::get('user_id'),
                    'old' => $oldStatus,
                    'new' => $newStatus,
                    'reason' => $newStatus === 1 ? null : trim((string) ($_POST['reason'] ?? '')),
                ]);
                $db->commit();
                (new Audit())->log((int) Session::get('user_id'), 'account_status_changed', 'Changed account status for user #' . $userId);
            } elseif ($action === 'set_permission') {
                $this->requirePermission('permissions.manage');
                $roleId = (int) $_POST['role_id'];
                $permissionId = (int) $_POST['permission_id'];
                $enabled = (int) ($_POST['enabled'] ?? 0) === 1;
                $statement = $enabled
                    ? $db->prepare('INSERT IGNORE INTO role_permissions(role_id,permission_id) VALUES(:role,:permission)')
                    : $db->prepare('DELETE FROM role_permissions WHERE role_id=:role AND permission_id=:permission');
                $statement->execute(['role' => $roleId, 'permission' => $permissionId]);
                (new Audit())->log((int) Session::get('user_id'), 'permission_changed', 'Changed permission #' . $permissionId . ' for role #' . $roleId);
            } else {
                throw new \RuntimeException('Unknown RBAC action.');
            }
            Session::flash('success', 'RBAC settings updated.');
        } catch (\Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            Session::flash('error', $exception->getMessage());
        }
        $this->redirect('/rbac');
    }
}
