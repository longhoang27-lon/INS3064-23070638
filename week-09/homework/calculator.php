<?php
/**
 * Homework 09 - Robust Calculator
 * Name      : Pham Hoang Long
 * Student ID: 23070638
 * Date      : 2026-11-15
 */

// Start session before ANY output
session_start();

// Show every error level while developing
error_reporting(E_ALL);

// Vietnam time for log and history
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Log file in the same folder
define('LOG_FILE', __DIR__ . '/calculator_errors.log');

// Allowed operators (whitelist)
const ALLOWED_OPERATORS = ['+', '-', '*', '/', '%', '**'];

/* ==================================================================
 * Custom exception classes
 * Each class has a default user-friendly message, but can take its own.
 * NOTE: OverflowException is BUILT INTO PHP -> do NOT declare it again.
 * ================================================================== */

// Wrong input (empty, not a number)
class InvalidInputException extends Exception
{
    public function __construct(string $message = 'Please enter valid numbers in both fields.')
    {
        parent::__construct($message);
    }
}

// Operator not in the allowed list
class InvalidOperatorException extends Exception
{
    public function __construct(string $message = 'Please choose an operator from the list: + - * / % **')
    {
        parent::__construct($message);
    }
}

// Division or modulo by zero
class DivisionByZeroException extends Exception
{
    public function __construct(string $message = 'You cannot divide by zero. Please enter a second number other than 0.')
    {
        parent::__construct($message);
    }
}

/* ==================================================================
 * Read the submitted form
 * ================================================================== */

// Default values for the first visit (GET)
$num1     = '';
$operator = '+';
$num2     = '';
$action   = '';

// Only read data when the form was submitted (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // filter_input() returns null if the field is missing -> ?? '' gives an empty string
    $num1     = (string) (filter_input(INPUT_POST, 'num1') ?? '');
    $operator = (string) (filter_input(INPUT_POST, 'operator') ?? '');
    $num2     = (string) (filter_input(INPUT_POST, 'num2') ?? '');
    // Which button was clicked: "calculate" or "clear"
    $action   = (string) (filter_input(INPUT_POST, 'action') ?? 'calculate');
}

// Short helper for safe output (prevents XSS)
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

/* ==================================================================
 * Validate input + calculate
 * ================================================================== */

/**
 * Check one input box and turn the text into a number.
 */
function parseNumber(string $raw, string $fieldName): int|float
{
    $raw = trim($raw); // remove spaces at both ends

    // Empty box
    if ($raw === '') {
        throw new InvalidInputException("The $fieldName is empty. Please type a number, e.g. 10 or 2.5.");
    }

    // Not a number: "abc", "5a"...
    if (!is_numeric($raw)) {
        throw new InvalidInputException("\"$raw\" is not a number. Please type digits only in the $fieldName, e.g. 10 or 2.5.");
    }

    $number = $raw + 0; // "10" -> int 10, "2.5" -> float 2.5

    // "1e999" passes is_numeric() but becomes INF (infinity) -> reject
    if (is_float($number) && !is_finite($number)) {
        throw new InvalidInputException("The $fieldName is too large. Please enter a smaller number.");
    }

    return $number;
}

/**
 * Do the math. Check order: operator -> divide by zero -> calculate -> overflow.
 */
function calculate(int|float $a, string $op, int|float $b): int|float
{
    // 1. Operator must be in the whitelist (true = strict comparison)
    if (!in_array($op, ALLOWED_OPERATORS, true)) {
        throw new InvalidOperatorException();
    }

    // 2. Division / modulo by zero
    if ($op === '/' && $b == 0) {
        throw new DivisionByZeroException();
    }
    if ($op === '%' && $b == 0) {
        throw new DivisionByZeroException('You cannot take the remainder (modulo) of division by zero. Please enter a second number other than 0.');
    }
    // 0 to a negative power = 1 / 0
    if ($op === '**' && $a == 0 && $b < 0) {
        throw new DivisionByZeroException('0 raised to a negative power means dividing by zero. Please use a positive exponent.');
    }

    // 3. Calculate: match picks the arm that equals $op
    $result = match ($op) {
        '+'  => $a + $b,
        '-'  => $a - $b,
        '*'  => $a * $b,
        '/'  => $a / $b,
        // % only works with integers; fmod() handles decimals (7.5 % 2)
        '%'  => (is_int($a) && is_int($b)) ? $a % $b : fmod($a, $b),
        '**' => $a ** $b,
    };

    // 4. Overflow: PHP does NOT throw, it silently returns INF / NAN
    if (is_float($result) && is_infinite($result)) {
        throw new OverflowException('The result is too large for PHP to store. Please use smaller numbers.');
    }
    if (is_float($result) && is_nan($result)) {
        throw new OverflowException('The result is not a real number (e.g. a negative number to a fractional power). Please change your input.');
    }

    return $result;
}

/**
 * Format the result: 4 decimals for division, whole numbers for other operations.
 */
function formatResult(int|float $result, string $op): string
{
    // Division: always 4 decimals, e.g. 10 / 3 = 3.3333, 10 / 2 = 5.0000
    if ($op === '/') {
        return number_format($result, 4, '.', '');
    }

    // Already an integer -> print as is
    if (is_int($result)) {
        return (string) $result;
    }

    // Float with no fractional part (e.g. 2.5 * 2 = 5.0) -> show "5"
    if (floor($result) == $result && abs($result) < 1e15) {
        return number_format($result, 0, '.', '');
    }

    // Very large number -> scientific notation, e.g. 9.2234e+18
    if (abs($result) >= 1e15) {
        return sprintf('%.4e', $result);
    }

    // Decimal input such as 2.5 + 1 -> keep decimals (max 4), drop trailing zeros
    return rtrim(rtrim(number_format($result, 4, '.', ''), '0'), '.');
}

/**
 * Append one line to the log file. Exact format required by the brief:
 * [YYYY-MM-DD HH:MM:SS] ExceptionType: message | Input: "a op b" | IP: user_ip
 */
function logError(Throwable $e, string $input): void
{
    // Remove line breaks so nobody can fake extra log lines (log injection)
    $input = str_replace(["\r", "\n"], ' ', $input);

    // Visitor's IP address; ?? in case it is missing
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $line = sprintf(
        "[%s] %s: %s | Input: \"%s\" | IP: %s\n",
        date('Y-m-d H:i:s'),   // [2026-11-15 16:45:00]
        get_class($e),         // class name, e.g. DivisionByZeroException
        $e->getMessage(),      // the message
        $input,                // "10 / 0"
        $ip                    // 127.0.0.1 or ::1
    );

    // FILE_APPEND = add to the end, never overwrite; LOCK_EX = one writer at a time
    if (@file_put_contents(LOG_FILE, $line, FILE_APPEND | LOCK_EX) === false) {
        // Fallback: PHP's own error log, so the error is never lost
        error_log(trim($line));
    }
}

/* ==================================================================
 * Handle the Calculate button
 * ================================================================== */

$message = '';  // text for the message box
$msgType = '';  // success | error | warning

// Create the history list the first time
if (!isset($_SESSION['history']) || !is_array($_SESSION['history'])) {
    $_SESSION['history'] = [];
}

// "Clear History" button: empty the list, show a yellow warning
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'clear') {
    $_SESSION['history'] = [];
    $message = 'Calculation history has been cleared.';
    $msgType = 'warning';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'calculate') {
    // What the user typed, used in the log
    $inputText = trim($num1) . ' ' . $operator . ' ' . trim($num2);

    try {
        // Validate early, fail fast: first number, second number, then the math
        $a      = parseNumber($num1, 'first number');
        $b      = parseNumber($num2, 'second number');
        $result = calculate($a, $operator, $b);

        // Only reached when nothing was thrown
        $expression = $inputText;
        $formatted  = formatResult($result, $operator);
        $message    = "$expression = $formatted";
        $msgType    = 'success';

        // Save the successful calculation in the session
        $_SESSION['history'][] = [
            'expression' => $expression,
            'result'     => $formatted,
            'timestamp'  => date('Y-m-d H:i:s'),
        ];
    } catch (InvalidInputException $e) {
        logError($e, $inputText);
        $message = $e->getMessage();
        $msgType = 'error';
    } catch (InvalidOperatorException $e) {
        logError($e, $inputText);
        $message = $e->getMessage();
        $msgType = 'error';
    } catch (DivisionByZeroException $e) {
        logError($e, $inputText);
        $message = $e->getMessage();
        $msgType = 'error';
    } catch (OverflowException $e) {
        logError($e, $inputText);
        $message = $e->getMessage();
        $msgType = 'error';
    } catch (Throwable $e) {
        // Anything unexpected (Exception OR PHP Error): log the real detail,
        // but never show it to the user.
        logError($e, $inputText);
        $message = 'Something unexpected went wrong. Please check your input and try again.';
        $msgType = 'error';
    }
}

// Most recent first (the session keeps oldest first)
$history = array_reverse($_SESSION['history']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Robust Calculator - HW09</title>
    <!-- Make the page fit phone screens -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Page layout */
        * { box-sizing: border-box; }
        body {
            max-width: 640px;            /* not too wide on big screens */
            margin: 0 auto;              /* center the page */
            padding: 24px 16px;
            font-family: Arial, Helvetica, sans-serif;
            background: #f0f2f5;
            color: #222;
        }
        h1 { font-size: 1.6rem; margin: 0 0 16px; }
        h2 { font-size: 1.15rem; margin: 24px 0 10px; }

        /* Form: white card, items wrap to a new line on small screens */
        form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            background: #fff;
            padding: 16px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }
        form input, form select {
            flex: 1 1 120px;
            padding: 10px;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        form select { flex: 0 1 80px; }
        form button {
            padding: 10px 18px;
            font-size: 1rem;
            border: 0;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
        }
        button[value="calculate"] { background: #1a73e8; }  /* blue */
        button[value="clear"]     { background: #6c757d; }  /* grey */
        form button:hover { opacity: .9; }

        /* Message boxes: green = success, red = error, yellow = warning */
        .msg {
            padding: 12px 14px;
            margin-bottom: 16px;
            border-radius: 6px;
            border-left: 5px solid;
        }
        .msg.success { background: #e6f4ea; border-color: #1e8e3e; color: #145c2a; font-size: 1.2rem; font-weight: bold; }
        .msg.error   { background: #fce8e6; border-color: #d93025; color: #8a1c14; }
        .msg.warning { background: #fef7e0; border-color: #f9ab00; color: #7a5600; }

        /* History table */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #e3e3e3; }
        th { background: #f7f7f7; }
        tbody tr:nth-child(even) { background: #fafafa; }  /* zebra rows */
        .empty { color: #777; font-style: italic; }
    </style>
</head>
<body>
    <h1>Robust Calculator</h1>

    <!-- Message box: green / red / yellow -->
    <?php if ($message !== ''): ?>
        <div class="msg <?= e($msgType) ?>">
            <?= $msgType === 'error' ? '<strong>Error:</strong> ' : '' ?><?= e($message) ?>
        </div>
    <?php endif; ?>

    <!-- Form posts back to this same file -->
    <form method="post" action="<?= e($_SERVER['PHP_SELF']) ?>">
        <!-- type="text" so "abc" reaches the server for validation -->
        <input type="text" name="num1" placeholder="First number"
               inputmode="decimal" value="<?= e($num1) ?>">

        <select name="operator">
            <?php foreach (ALLOWED_OPERATORS as $op): ?>
                <option value="<?= e($op) ?>" <?= $op === $operator ? 'selected' : '' ?>><?= e($op) ?></option>
            <?php endforeach; ?>
        </select>

        <input type="text" name="num2" placeholder="Second number"
               inputmode="decimal" value="<?= e($num2) ?>">

        <!-- Two buttons, same name, different value -->
        <button type="submit" name="action" value="calculate">Calculate</button>
        <button type="submit" name="action" value="clear">Clear History</button>
    </form>

    <!-- History table -->
    <h2>History (most recent first)</h2>
    <?php if (empty($history)): ?>
        <p class="empty">No calculations yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>#</th><th>Expression</th><th>Result</th><th>Time</th></tr>
            </thead>
            <tbody>
                <?php foreach ($history as $i => $row): ?>
                    <tr>
                        <!-- Numbering counts down: newest has the biggest number -->
                        <td><?= count($history) - $i ?></td>
                        <td><?= e($row['expression']) ?></td>
                        <td><?= e($row['result']) ?></td>
                        <td><?= e($row['timestamp']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html> 
