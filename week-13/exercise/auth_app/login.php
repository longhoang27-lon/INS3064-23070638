<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 13 - Exercise 13 (A + B) - login with password_verify() and "Remember Me"
 */

require_once __DIR__ . '/config.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error    = null;
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = :u');
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        loginUser($user);
        if (!empty($_POST['remember'])) {
            issueRememberToken($pdo, (int) $user['id']);
        }
        setFlash('success', 'Welcome, ' . $user['username'] . '!');
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid username or password.'; // never say which one was wrong
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<div class="box">
    <h1>Login</h1>
    <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" action="login.php">
        <label>Username <input type="text" name="username" value="<?= e($username) ?>" required autofocus></label>
        <label>Password <input type="password" name="password" required></label>
        <label class="check"><input type="checkbox" name="remember" value="1"> Remember Me (30 days)</label>
        <button type="submit" class="btn">Login</button>
    </form>
    <p>No account? <a href="register.php">Register</a></p>
    <p class="hint">Demo accounts: admin / admin123 · student / student123</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
