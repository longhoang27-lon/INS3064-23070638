<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 02 - Exercise A: "BMI Calculator"
 *             BMI = weight (kg) / height (m)^2, classified with if/elseif/else.
 */

// Main example
$height = 1.72; // metres
$weight = 65;   // kilograms

// Work out the BMI and round it to 2 decimal places
$bmi = $weight / ($height * $height);
$bmi = round($bmi, 2);

// Classify the result
if ($bmi < 18.5) {
    $category = "Underweight";
} elseif ($bmi < 25) {
    $category = "Normal weight";
} elseif ($bmi < 30) {
    $category = "Overweight";
} else {
    $category = "Obese";
}

/*
 * Bonus: the same logic as a function, so it can be reused for many test cases.
 * Returns an array with the BMI value and its category.
 */
function calculateBmi($height, $weight)
{
    $value = round($weight / ($height * $height), 2);

    if ($value < 18.5) {
        $label = "Underweight";
    } elseif ($value < 25) {
        $label = "Normal weight";
    } elseif ($value < 30) {
        $label = "Overweight";
    } else {
        $label = "Obese";
    }

    return ["bmi" => $value, "category" => $label];
}

// Test cases: one for each category
$testCases = [
    ["height" => 1.80, "weight" => 55],
    ["height" => 1.65, "weight" => 60],
    ["height" => 1.75, "weight" => 85],
    ["height" => 1.60, "weight" => 90],
];

// CSS class for each category, used to colour the table
$colors = [
    "Underweight"   => "under",
    "Normal weight" => "normal",
    "Overweight"    => "over",
    "Obese"         => "obese",
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 640px; margin: 40px auto; padding: 0 16px; color: #333; }
        .result { background: #f1f8ff; border-left: 5px solid #1c7ed6; padding: 12px 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: center; }
        th { background: #1c7ed6; color: #fff; }
        .under  { background: #d0ebff; }
        .normal { background: #d3f9d8; }
        .over   { background: #fff3bf; }
        .obese  { background: #ffe3e3; }
    </style>
</head>
<body>
    <h1>BMI Calculator</h1>

    <div class="result">
        <p>Height: <strong><?php echo $height; ?> m</strong></p>
        <p>Weight: <strong><?php echo $weight; ?> kg</strong></p>
        <p>BMI: <strong><?php echo $bmi; ?></strong></p>
        <p>Category: <strong><?php echo $category; ?></strong></p>
    </div>

    <h2>Test cases (bonus)</h2>
    <table>
        <tr>
            <th>#</th>
            <th>Height (m)</th>
            <th>Weight (kg)</th>
            <th>BMI</th>
            <th>Category</th>
        </tr>
        <?php foreach ($testCases as $index => $case): ?>
            <?php $result = calculateBmi($case["height"], $case["weight"]); ?>
            <tr class="<?php echo $colors[$result["category"]]; ?>">
                <td><?php echo $index + 1; ?></td>
                <td><?php echo $case["height"]; ?></td>
                <td><?php echo $case["weight"]; ?></td>
                <td><?php echo $result["bmi"]; ?></td>
                <td><?php echo $result["category"]; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
