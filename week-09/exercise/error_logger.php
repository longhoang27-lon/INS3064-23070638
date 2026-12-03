<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 09 - Exercise C (bonus): Error Logger
 *             A reusable ErrorLogger class (INFO / WARNING / ERROR) used by the
 *             registration form from Exercise A. The last 5 entries are shown on the page.
 *             logs/.htaccess blocks the log file from being opened in the browser.
 */
date_default_timezone_set('Asia/Ho_Chi_Minh');

class ErrorLogger
{
    private string $logFile;

    public function __construct(string $logFile = 'logs/app.log')
    {
        $this->logFile = $logFile;

        // Create the folder the first time the logger is used
        $dir = dirname($this->logFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }

    public function info(string $message): void
    {
        $this->write('INFO', $message);
    }

    public function warning(string $message): void
    {
        $this->write('WARNING', $message);
    }

    public function error(string $message): void
    {
        $this->write('ERROR', $message);
    }

    /**
     * Append one line: [YYYY-MM-DD HH:MM:SS] [LEVEL] message
     * FILE_APPEND adds to the end instead of overwriting; LOCK_EX stops two
     * requests writing at the same moment.
     */
    private function write(string $level, string $message): void
    {
        // Remove line breaks so one entry is always one line
        $message   = str_replace(["\r", "\n"], ' ', $message);
        $timestamp = date('Y-m-d H:i:s');
        $entry     = "[$timestamp] [$level] $message" . PHP_EOL;

        file_put_contents($this->logFile, $entry, FILE_APPEND | LOCK_EX);
    }

    /**
     * The last $count lines of the log file (empty array if there is no file yet).
     */
    public function getRecentLogs(int $count = 5): array
    {
        if (!is_file($this->logFile)) {
            return [];
        }

        $lines = file($this->logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return [];
        }

        return array_slice($lines, -$count);
    }
}

// ============================================
// Registration form (Exercise A) + logging
// ============================================
$logger         = new ErrorLogger(__DIR__ . '/logs/app.log');
$success        = false;
$errorMessage   = '';
$successMessage = '';
$username       = '';
$email          = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    $logger->info("Registration attempt for username: $username");

    try {
        if ($username === '' || $email === '' || $password === '' || $confirm === '') {
            $logger->warning("Validation failed: empty fields");
            throw new Exception("All fields are required.");
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $logger->warning("Validation failed: invalid email '$email'");
            throw new Exception("Please enter a valid email address.");
        }

        if (strlen($password) < 8) {
            $logger->warning("Validation failed: password too short");
            throw new Exception("Password must be at least 8 characters.");
        }

        if ($password !== $confirm) {
            $logger->warning("Validation failed: passwords don't match");
            throw new Exception("Passwords do not match.");
        }

        if ($username === 'admin') {
            $logger->warning("Duplicate username attempt: admin");
            throw new Exception("Username 'admin' is already taken.");
        }

        if (str_starts_with($username, 'error_')) {
            $logger->error("Database save failed for username: $username");
            throw new Exception("Failed to save user to database.");
        }

        $logger->info("User registered successfully: $username");
        $success        = true;
        $successMessage = "User '$username' registered successfully!";
    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
}

$recentLogs = $logger->getRecentLogs(5);

// CSS class from the level inside the line, e.g. "[WARNING]" -> "warning"
function levelClass(string $line): string
{
    if (preg_match('/\[(INFO|WARNING|ERROR)\]/', $line, $match)) {
        return strtolower($match[1]);
    }
    return '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session 09 — Error Logger</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 0 16px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        .success { background: #d4edda; border: 1px solid #28a745; padding: 15px; border-radius: 4px; margin-bottom: 15px; }
        .error   { background: #f8d7da; border: 1px solid #dc3545; padding: 15px; border-radius: 4px; margin-bottom: 15px; }
        .log-box { background: #1e1e1e; color: #d4d4d4; padding: 15px; border-radius: 4px; font-family: 'Courier New', monospace; font-size: 0.85em; margin-top: 20px; overflow-x: auto; }
        .log-box div { white-space: pre; }
        .log-box .info    { color: #4fc1ff; }
        .log-box .warning { color: #cca700; }
        .log-box .error   { color: #f44747; }
    </style>
</head>
<body>
    <h1>📋 Error Logger Demo</h1>

    <?php if ($success): ?>
        <div class="success">✅ <?= htmlspecialchars($successMessage) ?></div>
    <?php elseif ($errorMessage !== ''): ?>
        <div class="error">❌ <?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password">
        </div>
        <button type="submit">Register</button>
    </form>

    <h2>Last 5 log entries</h2>
    <div class="log-box">
        <?php if (empty($recentLogs)): ?>
            <div>(the log is empty - submit the form once)</div>
        <?php else: ?>
            <?php foreach ($recentLogs as $line): ?>
                <div class="<?= levelClass($line) ?>"><?= htmlspecialchars($line) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
