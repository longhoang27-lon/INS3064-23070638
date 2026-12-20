<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 13 - Exercise 13 (C, bonus) - admin only: list users, counts, change roles
 */

require_once __DIR__ . '/config.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
    $role   = $_POST['role'] ?? '';

    if ($userId === (int) $_SESSION['user_id']) {
        setFlash('error', 'You cannot change your own role.');
    } elseif ($userId && in_array($role, ['user', 'admin'], true)) {
        $stmt = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
        $stmt->execute([':role' => $role, ':id' => $userId]);
        setFlash('success', 'Role updated.');
    } else {
        setFlash('error', 'Invalid request.');
    }
    header('Location: admin_dashboard.php');
    exit;
}

$users  = $pdo->query('SELECT id, username, email, role, created_at FROM users ORDER BY id')->fetchAll();
$admins = count(array_filter($users, fn($u) => $u['role'] === 'admin'));

$pageTitle = 'Admin Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="box wide">
    <h1>Admin Dashboard</h1>
    <p>Total users: <strong><?= count($users) ?></strong> · Admins: <strong><?= $admins ?></strong></p>

    <table>
        <thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Created</th><th>Change role</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= e($u['username']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="role role-<?= e($u['role']) ?>"><?= e($u['role']) ?></span></td>
                <td><?= e($u['created_at']) ?></td>
                <td>
                    <?php if ((int) $u['id'] === (int) $_SESSION['user_id']): ?>
                        <em>(you)</em>
                    <?php else: ?>
                        <form method="POST" action="admin_dashboard.php" class="inline">
                            <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                            <select name="role">
                                <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                            </select>
                            <button type="submit" class="btn btn-small">Save</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
