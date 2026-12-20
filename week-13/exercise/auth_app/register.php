<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 13 - Exercise 13 (A) - registration with validation and password_hash()
 */

require_once __DIR__ . '/config.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$old    = ['username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['username'] = trim((string) ($_POST['username'] ?? ''));
    $old['email']    = trim((string) ($_POST['email'] ?? ''));
    $password        = (string) ($_POST['password'] ?? '');
    $confirm         = (string) ($_POST['confirm_password'] ?? '');

    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $old['username'])) {
        $errors[] = 'Username must be 3–30 letters, numbers or underscores.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT username, email FROM users WHERE username = :u OR email = :e');
        $stmt->execute([':u' => $old['username'], ':e' => $old['email']]);
        foreach ($stmt->fetchAll() as $row) {
            if (strcasecmp($row['username'], $old['username']) === 0) {
                $errors[] = 'This username is already taken.';
            }
            if (strcasecmp($row['email'], $old['email']) === 0) {
                $errors[] = 'This email is already registered.';
            }
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (:u, :e, :p)');
        $stmt->execute([
            ':u' => $old['username'],
            ':e' => $old['email'],
            ':p' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        setFlash('success', 'Registration successful. Please log in.');
        header('Location: login.php');
        exit;
    }
}

$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
?>
<div class="box">
    <h1>Register</h1>
    <?php if ($errors): ?>
        <div class="flash flash-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="POST" action="register.php">
        <label>Username <input type="text" name="username" value="<?= e($old['username']) ?>" required></label>
        <label>Email <input type="email" name="email" value="<?= e($old['email']) ?>" required></label>
        <label>Password <input type="password" name="password" required></label>
        <label>Confirm Password <input type="password" name="confirm_password" required></label>
        <button type="submit" class="btn">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
