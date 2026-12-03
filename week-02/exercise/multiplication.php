<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 02 - Exercise B: "Multiplication Table"
 *             Build the 2-9 multiplication table with nested for loops.
 */

$max = 9; // the table goes from 2 to $max

// Build the whole table as one HTML string
$html = "<table>";

// Header row with the factors 2..$max
$html .= "<tr><th>&times;</th>";
for ($col = 2; $col <= $max; $col++) {
    $html .= "<th>" . $col . "</th>";
}
$html .= "</tr>";

// Outer loop = rows (multipliers 1-10), inner loop = columns (factors 2-$max)
for ($row = 1; $row <= 10; $row++) {
    $html .= "<tr>";
    $html .= "<th>" . $row . "</th>";

    for ($col = 2; $col <= $max; $col++) {
        $result = $row * $col;

        // Bonus: highlight multiples of 10 and perfect squares
        $class = "";
        $root  = (int) sqrt($result);
        if ($result % 10 === 0) {
            $class = "ten";
        } elseif ($root * $root === $result) {
            $class = "square";
        }

        $html .= "<td class='" . $class . "'>" . $row . " &times; " . $col . " = " . $result . "</td>";
    }

    $html .= "</tr>";
}

$html .= "</table>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px 16px; color: #333; }
        .wrap { overflow-x: auto; }
        table { border-collapse: collapse; margin: 0 auto; }
        th, td { border: 1px solid #999; padding: 6px 10px; text-align: center; white-space: nowrap; }
        th { background: #364fc7; color: #fff; }
        tr:nth-child(even) td { background: #f1f3f5; }
        tr:nth-child(odd) td  { background: #ffffff; }
        td.ten    { background: #ffd8a8 !important; font-weight: bold; }
        td.square { background: #b2f2bb !important; font-weight: bold; }
        .legend { text-align: center; margin-top: 12px; }
        .legend span { padding: 2px 8px; margin: 0 6px; }
    </style>
</head>
<body>
    <h1 style="text-align:center;">Multiplication Table (2 - <?php echo $max; ?>)</h1>
    <div class="wrap"><?php echo $html; ?></div>
    <p class="legend">
        <span style="background:#ffd8a8;">Multiple of 10</span>
        <span style="background:#b2f2bb;">Perfect square</span>
    </p>
</body>
</html>
