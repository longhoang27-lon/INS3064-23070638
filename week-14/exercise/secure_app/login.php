<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Exercise 14 (A) - secure login
 *             1. CSRF token checked FIRST  2. prepared statement  3. password_verify
 *             4. session_regenerate_id(true)  5. generic error  6. all output escaped
 */
require_once 'config.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$old    = ['username' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Step 1: CSRF token FIRST, before any other logic
    if (!verifyCSRF()) {
        http_response_code(403);
        $errors[] = 'Invalid form submission. Please try again.';
    } else {
        // Step 2: read the inputs
        $old['username'] = trim((string) ($_POST['username'] ?? ''));
        $password        = (string) ($_POST['password'] ?? '');

        // Step 3: look the user up with a prepared statement (input never touches the SQL)
        $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = ?');
        $stmt->execute([$old['username']]);
        $user = $stmt->fetch();

        // Step 4: check the hashed password
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);                      // new session id: stops session fixation
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // new token for the logged-in session
            $_SESSION['user_id']    = (int) $user['id'];
            $_SESSION['username']   = $user['username'];
            $_SESSION['login_time'] = date('Y-m-d H:i:s');

            header('Location: dashboard.php');
            exit;
        }
        // Step 5: same message for a wrong username and a wrong password
        $errors[] = 'Invalid username or password.';
    }
}

$pageTitle = 'Secure Login';
require 'includes/header.php';
?>
<div class="box">
    <h1>🔐 Secure Login</h1>

    <?php if ($errors): ?>
        <div class="errors">
            <?php foreach ($errors as $err): ?>
                <p>❌ <?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <?= csrfField() ?>
        <label>Username:
            <input type="text" name="username" value="<?= e($old['username']) ?>" required autofocus>
        </label>
        <label>Password:
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn">Login</button>
    </form>
    <p><a href="register.php">Create an account</a></p>
    <p class="hint">Test account: testuser / password123</p>
</div>
<?php require 'includes/footer.php'; ?>
