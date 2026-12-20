<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 13 - Exercise 13 (A + C) - protected dashboard
 */

require_once __DIR__ . '/config.php';
requireLogin();

$stmt = $pdo->prepare('SELECT username, email, role, created_at FROM users WHERE id = :id');
$stmt->execute([':id' => $_SESSION['user_id']]);
$me = $stmt->fetch();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="box wide">
    <h1>Welcome, <?= e($_SESSION['username']) ?>!</h1>
    <p>This page is only visible after login.</p>

    <h2>My account</h2>
    <table>
        <tr><th>Username</th><td><?= e($me['username']) ?></td></tr>
        <tr><th>Email</th><td><?= e($me['email']) ?></td></tr>
        <tr><th>Role</th><td><?= e($me['role']) ?></td></tr>
        <tr><th>Member since</th><td><?= e($me['created_at']) ?></td></tr>
    </table>

    <?php if ($_SESSION['role'] === 'admin'): ?>
        <p><a href="admin_dashboard.php" class="btn">Go to the admin dashboard</a></p>
    <?php endif; ?>
    <p><a href="logout.php">Logout</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
