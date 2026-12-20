<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Exercise 14 (C, bonus) - secure_version.php
 *             Same features as vulnerable.php.txt (search, login, bio update,
 *             avatar upload) with all 17 issues fixed. See security_audit.md.
 */

// Fix #1, #2, #16, #17: config.php starts a secure session, sends the security
// headers, hides error details and connects with PDO (real prepared statements).
require_once __DIR__ . '/../config.php';

$messages = []; // ['type' => 'success'|'error', 'text' => '...']; printed with e() (fix #11, #15)
$results  = null;
$query    = '';

// ===== SEARCH FEATURE (GET: reads only, changes nothing) =====
if (isset($_GET['q'])) {
    $query = trim((string) $_GET['q']);
    // Fix #3: the search text is a bound parameter; % and _ typed by the user are escaped
    $like  = '%' . addcslashes($query, '%_\\') . '%';
    $stmt  = $pdo->prepare('SELECT username, email FROM users WHERE username LIKE ? ORDER BY username LIMIT 50');
    $stmt->execute([$like]);
    $results = $stmt->fetchAll();
}

// ===== POST FEATURES: CSRF first (fix #1, #10) =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF()) {
        http_response_code(403);
        $messages[] = ['type' => 'error', 'text' => 'Invalid form submission. Please try again.'];

    // ===== LOGIN FEATURE =====
    } elseif (isset($_POST['login'])) {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        // Fix #5: prepared statement; Fix #6: hashed password + password_verify
        $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true); // Fix #7: new session id after login
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['user_id']    = (int) $user['id'];
            $_SESSION['username']   = $user['username'];
            $_SESSION['login_time'] = date('Y-m-d H:i:s');
            $messages[] = ['type' => 'success', 'text' => 'Welcome, ' . $user['username'] . '!'];
        } else {
            // Fix #8: one generic message, the username is not repeated or confirmed
            $messages[] = ['type' => 'error', 'text' => 'Invalid username or password.'];
        }

    // ===== PROFILE UPDATE =====
    } elseif (isset($_POST['update_bio'])) {
        if (!isLoggedIn()) {
            $messages[] = ['type' => 'error', 'text' => 'Please log in first.'];
        } else {
            $bio = trim((string) ($_POST['bio'] ?? ''));
            if (mb_strlen($bio) > 500) {
                $messages[] = ['type' => 'error', 'text' => 'Bio must be 500 characters or fewer.'];
            } else {
                // Fix #9: both values are bound parameters (the id comes from the session, as an int)
                $stmt = $pdo->prepare('UPDATE users SET bio = ? WHERE id = ?');
                $stmt->execute([$bio, (int) $_SESSION['user_id']]);
                $messages[] = ['type' => 'success', 'text' => 'Bio updated! You wrote: ' . $bio];
            }
        }

    // ===== FILE UPLOAD =====
    } elseif (isset($_FILES['avatar'])) {
        $file = $_FILES['avatar'];
        if (!isLoggedIn()) {
            $messages[] = ['type' => 'error', 'text' => 'Please log in first.'];
        } elseif ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            $messages[] = ['type' => 'error', 'text' => 'The upload failed or the file exceeds 2 MB.'];
        } elseif ($file['size'] > MAX_UPLOAD_SIZE) {
            // Fix #13: size limit
            $messages[] = ['type' => 'error', 'text' => 'File size (' . formatSize((int) $file['size']) . ') exceeds the 2 MB limit.'];
        } else {
            // Fix #12: real MIME type with finfo, extension must match
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!isset(ALLOWED_IMAGES[$mime]) || !in_array($ext, ALLOWED_IMAGES[$mime]['ext'], true)) {
                $messages[] = ['type' => 'error', 'text' => 'Only JPEG, PNG, GIF, and WebP images are allowed. Detected type: ' . $mime];
            } else {
                // Fix #12 + #14: random name, stored in secure_uploads/ (blocked by .htaccess)
                $safeName = bin2hex(random_bytes(16)) . ALLOWED_IMAGES[$mime]['save'];
                if (move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $safeName)) {
                    $original = mb_substr(basename($file['name']), 0, 255);
                    $stmt = $pdo->prepare('INSERT INTO uploaded_files (original_name, stored_name, mime_type, file_size) VALUES (?, ?, ?, ?)');
                    $stmt->execute([$original, $safeName, $mime, (int) $file['size']]);
                    // Fix #15: the original name is escaped when printed below
                    $messages[] = ['type' => 'success', 'text' => 'Avatar uploaded: ' . $original . ' (stored as ' . $safeName . ')'];
                } else {
                    $messages[] = ['type' => 'error', 'text' => 'Could not save the file.'];
                }
            }
        }
    }
}

// Current bio (for the form)
$bio = '';
if (isLoggedIn()) {
    $stmt = $pdo->prepare('SELECT bio FROM users WHERE id = ?');
    $stmt->execute([(int) $_SESSION['user_id']]);
    $bio = (string) $stmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure version | Exercise 14 C</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<nav class="nav">
    <a href="../dashboard.php" class="brand">🛡️ Secure App</a>
    <div class="nav-links">
        <span>Exercise C: secure_version.php</span>
        <a href="security_audit.md">Audit report</a>
    </div>
</nav>
<main>
    <?php foreach ($messages as $m): ?>
        <div class="flash flash-<?= $m['type'] === 'error' ? 'error' : 'success' ?>"><?= e($m['text']) ?></div>
    <?php endforeach; ?>

    <div class="box wide">
        <h1>🔍 Secure version of vulnerable.php</h1>
        <p class="hint">
            <?= isLoggedIn() ? 'Logged in as ' . e($_SESSION['username']) . '.' : 'Not logged in (testuser / password123).' ?>
        </p>

        <h2>Search users</h2>
        <form method="GET" action="secure_version.php" class="inline">
            <input type="text" name="q" value="<?= e($query) ?>" placeholder="username">
            <button type="submit" class="btn">Search</button>
        </form>
        <?php if ($results !== null): ?>
            <!-- Fix #4: the search text and every row are escaped -->
            <h3>Search Results for: <?= e($query) ?></h3>
            <?php if (!$results): ?><p class="hint">No users found.</p><?php endif; ?>
            <?php foreach ($results as $row): ?>
                <div class="user"><strong><?= e($row['username']) ?></strong> — <?= e($row['email']) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <h2>Login</h2>
        <form method="POST" action="secure_version.php">
            <?= csrfField() ?>
            <label>Username: <input type="text" name="username" required></label>
            <label>Password: <input type="password" name="password" required></label>
            <button type="submit" name="login" value="1" class="btn">Login</button>
        </form>

        <h2>Update bio</h2>
        <form method="POST" action="secure_version.php">
            <?= csrfField() ?>
            <label>Bio: <textarea name="bio" rows="3" maxlength="500"><?= e($bio) ?></textarea></label>
            <button type="submit" name="update_bio" value="1" class="btn">Save bio</button>
        </form>

        <h2>Upload avatar</h2>
        <form method="POST" action="secure_version.php" enctype="multipart/form-data">
            <?= csrfField() ?>
            <label>Image (max 2 MB): <input type="file" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp" required></label>
            <button type="submit" class="btn">Upload</button>
        </form>
    </div>
</main>
<footer>© 2026 Secure App · Pham Hoang Long (23070638)</footer>
</body>
</html>
