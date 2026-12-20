<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Exercise 14 (A) - secure registration
 *             CSRF first, validation, uniqueness with prepared statements,
 *             password_hash(PASSWORD_DEFAULT), INSERT with a prepared statement.
 */
require_once 'config.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$old    = ['username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF()) {
        http_response_code(403);
        $errors[] = 'Invalid form submission. Please try again.';
    } else {
        $old['username'] = trim((string) ($_POST['username'] ?? ''));
        $old['email']    = trim((string) ($_POST['email'] ?? ''));
        $password        = (string) ($_POST['password'] ?? '');
        $confirm         = (string) ($_POST['confirm_password'] ?? '');

        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $old['username'])) {
            $errors[] = 'Username must be 3–30 letters, numbers or underscores.';
        }
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || strlen($old['email']) > 150) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }
        if ($password !== $confirm) {
            $errors[] = 'The two passwords do not match.';
        }

        // Uniqueness, only when the format is already fine
        if (!$errors) {
            $stmt = $pdo->prepare('SELECT username, email FROM users WHERE username = ? OR email = ?');
            $stmt->execute([$old['username'], $old['email']]);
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
            $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$old['username'], $old['email'], password_hash($password, PASSWORD_DEFAULT)]);

            setFlash('success', 'Account created. Please log in.');
            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = 'Register';
require 'includes/header.php';
?>
<div class="box">
    <h1>📝 Register</h1>

    <?php if ($errors): ?>
        <div class="errors">
            <?php foreach ($errors as $err): ?>
                <p>❌ <?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <?= csrfField() ?>
        <label>Username:
            <input type="text" name="username" value="<?= e($old['username']) ?>" required>
        </label>
        <label>Email:
            <input type="email" name="email" value="<?= e($old['email']) ?>" required>
        </label>
        <label>Password (min 8 characters):
            <input type="password" name="password" required>
        </label>
        <label>Confirm password:
            <input type="password" name="confirm_password" required>
        </label>
        <button type="submit" class="btn">Register</button>
    </form>
    <p><a href="login.php">Already have an account? Login</a></p>
</div>
<?php require 'includes/footer.php'; ?>
