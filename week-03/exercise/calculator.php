<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 03 - Exercise B: "Calculator Form"
 *             Two numbers + an operation from a dropdown, result shown as an equation.
 *             (Started from my first calculator draft and extended to match the sheet.)
 */

// Allowed operations: value sent by the form => symbol shown to the user
$operations = [
    "add"      => "+",
    "subtract" => "−",
    "multiply" => "×",
    "divide"   => "÷",
];

$number1   = $_POST["number1"] ?? "";
$number2   = $_POST["number2"] ?? "";
$operation = $_POST["operation"] ?? "add";
$result    = null;
$error     = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $number1 = trim($number1);
    $number2 = trim($number2);

    if ($number1 === "" || $number2 === "") {
        $error = "Please enter both numbers.";
    } elseif (!is_numeric($number1) || !is_numeric($number2)) {
        $error = "Both inputs must be numbers (for example 15 or 2.5).";
    } elseif (!array_key_exists($operation, $operations)) {
        $error = "Invalid operation.";
    } elseif ($operation === "divide" && (float) $number2 == 0) {
        $error = "Division by zero is not allowed.";
    } else {
        // Convert the strings to numbers before doing maths
        $a = $number1 + 0;
        $b = $number2 + 0;

        switch ($operation) {
            case "add":
                $result = $a + $b;
                break;
            case "subtract":
                $result = $a - $b;
                break;
            case "multiply":
                $result = $a * $b;
                break;
            case "divide":
                $result = $a / $b;
                break;
        }

        // Keep long decimals short (e.g. 10 / 3 = 3.3333)
        if (is_float($result)) {
            $result = round($result, 4);
        }
    }
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator Form</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto; padding: 0 16px; color: #333; }
        form { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        input, select { padding: 8px; font-size: 1em; }
        input { width: 120px; }
        button { padding: 9px 18px; background: #2f9e44; color: #fff; border: 0; border-radius: 4px; cursor: pointer; }
        .result { margin-top: 20px; font-size: 1.6em; background: #ebfbee; border: 1px solid #2f9e44; padding: 12px 18px; border-radius: 6px; }
        .error  { margin-top: 20px; background: #ffe3e3; border: 1px solid #e03131; padding: 12px 18px; border-radius: 6px; }
    </style>
</head>
<body>
    <h1>Calculator</h1>

    <form method="post" action="">
        <input type="text" name="number1" value="<?= e($number1) ?>" placeholder="Number 1">

        <select name="operation">
            <?php foreach ($operations as $value => $symbol): ?>
                <!-- "selected" keeps the chosen operation after submit -->
                <option value="<?= $value ?>" <?= $operation === $value ? "selected" : "" ?>><?= $symbol ?></option>
            <?php endforeach; ?>
        </select>

        <input type="text" name="number2" value="<?= e($number2) ?>" placeholder="Number 2">
        <button type="submit">Calculate</button>
    </form>

    <?php if ($error !== ""): ?>
        <div class="error"><?= e($error) ?></div>
    <?php elseif ($result !== null): ?>
        <div class="result">
            <?= e($number1) ?> <?= $operations[$operation] ?> <?= e($number2) ?> = <strong><?= e($result) ?></strong>
        </div>
    <?php endif; ?>
</body>
</html>
