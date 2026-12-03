<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 09 - Exercise B: Custom Exceptions
 *             ValidationException carries field errors, DatabaseException carries
 *             the failed SQL; each one is caught in its own catch block.
 */

// ============================================
// Custom exception classes
// ============================================

class ValidationException extends Exception
{
    private array $errors;

    public function __construct(array $errors)
    {
        $this->errors = $errors;
        parent::__construct("Validation failed with " . count($errors) . " error(s).");
    }

    // Field name => message
    public function getErrors(): array
    {
        return $this->errors;
    }
}

class DatabaseException extends Exception
{
    private string $query;

    public function __construct(string $message, string $query)
    {
        $this->query = $query;
        parent::__construct($message);
    }

    // The SQL that failed (for logging; never show it to real users)
    public function getQuery(): string
    {
        return $this->query;
    }
}

// ============================================
// Controller
// ============================================

class UserRegistrationController
{
    /**
     * Collect every problem first, then throw once with the whole list.
     */
    public function validate(array $data): void
    {
        $errors   = [];
        $username = trim($data['username'] ?? '');
        $email    = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if (strlen($username) < 3) {
            $errors['username'] = 'Username must be at least 3 characters.';
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    /**
     * Simulated database save: usernames starting with "db_error_" fail.
     */
    public function saveToDatabase(array $data): void
    {
        if (str_starts_with(trim($data['username']), 'db_error_')) {
            throw new DatabaseException(
                "Connection refused: Could not connect to MySQL server.",
                "INSERT INTO users (username, email) VALUES (?, ?)"
            );
        }
        // A real version would run a prepared INSERT here.
    }

    /**
     * Full workflow: validate -> save -> success message.
     * Exceptions are not caught here; they travel up to the caller.
     */
    public function register(array $data): string
    {
        $this->validate($data);
        $this->saveToDatabase($data);

        return "User '" . trim($data['username']) . "' registered successfully!";
    }
}

// ============================================
// Main script
// ============================================
$controller  = new UserRegistrationController();
$result      = '';
$resultType  = '';
$errors      = [];
$failedQuery = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $result     = $controller->register($_POST);
        $resultType = 'success';
    } catch (ValidationException $e) {
        // User mistakes: show every field error
        $errors     = $e->getErrors();
        $resultType = 'validation';
    } catch (DatabaseException $e) {
        // System problem: show the message and, for this exercise only, the query
        $result      = $e->getMessage();
        $failedQuery = $e->getQuery();
        $resultType  = 'database';
    } catch (Exception $e) {
        // Anything we did not expect
        $result     = "An unexpected error occurred: " . $e->getMessage();
        $resultType = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session 09 — Custom Exceptions</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 0 16px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        .field-error { color: red; font-size: 0.85em; margin-top: 3px; }
        .success { background: #d4edda; border: 1px solid #28a745; padding: 15px; border-radius: 4px; margin-bottom: 15px; }
        .validation-errors { background: #fff3cd; border: 1px solid #ffc107; padding: 15px; border-radius: 4px; margin-bottom: 15px; }
        .db-error, .other-error { background: #f8d7da; border: 1px solid #dc3545; padding: 15px; border-radius: 4px; margin-bottom: 15px; }
        code { background: #f4f4f4; padding: 2px 6px; font-size: 0.9em; }
    </style>
</head>
<body>
    <h1>🛡️ Custom Exception Handling</h1>

    <?php if ($resultType === 'success'): ?>
        <div class="success">✅ <?= htmlspecialchars($result) ?></div>
    <?php elseif ($resultType === 'validation'): ?>
        <div class="validation-errors">
            <strong>⚠ Validation Errors:</strong>
            <ul>
                <?php foreach ($errors as $field => $msg): ?>
                    <li><strong><?= htmlspecialchars($field) ?>:</strong> <?= htmlspecialchars($msg) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php elseif ($resultType === 'database'): ?>
        <div class="db-error">
            ❌ <strong>Database Error:</strong> <?= htmlspecialchars($result) ?><br>
            <small>Failed Query: <code><?= htmlspecialchars($failedQuery) ?></code></small>
        </div>
    <?php elseif ($resultType === 'error'): ?>
        <div class="other-error">❌ <?= htmlspecialchars($result) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            <?php if (isset($errors['username'])): ?><div class="field-error"><?= htmlspecialchars($errors['username']) ?></div><?php endif; ?>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            <?php if (isset($errors['email'])): ?><div class="field-error"><?= htmlspecialchars($errors['email']) ?></div><?php endif; ?>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            <?php if (isset($errors['password'])): ?><div class="field-error"><?= htmlspecialchars($errors['password']) ?></div><?php endif; ?>
        </div>
        <button type="submit">Register</button>
    </form>

    <hr>
    <p><strong>Test cases:</strong></p>
    <ul>
        <li>Leave fields empty → ValidationException</li>
        <li>Username <code>ab</code> → ValidationException (too short)</li>
        <li>Username <code>db_error_user</code> → DatabaseException</li>
        <li>Valid data → Success</li>
    </ul>
</body>
</html>
