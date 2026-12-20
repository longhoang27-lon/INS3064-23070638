<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Exercise 14 (A) - protected dashboard (all user data escaped)
 */
require_once 'config.php';
requireLogin();

$stmt = $pdo->prepare('SELECT username, email, created_at FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$pageTitle = 'Dashboard';
require 'includes/header.php';
?>
<div class="box wide">
    <h1>🏠 Secure Dashboard</h1>
    <p>Welcome, <strong><?= e($user['username']) ?></strong>!</p>
    <p>Logged in since: <?= e($_SESSION['login_time'] ?? '') ?></p>

    <table>
        <tr><th>Username</th><td><?= e($user['username']) ?></td></tr>
        <tr><th>Email</th><td><?= e($user['email']) ?></td></tr>
        <tr><th>Member since</th><td><?= e($user['created_at']) ?></td></tr>
    </table>

    <p>
        <a href="uploads_form.php" class="btn">📤 Upload a product image</a>
        <a href="audit/secure_version.php" class="btn btn-grey">🔍 Exercise C: secure version</a>
    </p>

    <form method="POST" action="logout.php">
        <?= csrfField() ?>
        <button type="submit" class="btn btn-red">Logout</button>
    </form>
</div>
<?php require 'includes/footer.php'; ?>
