<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 02 - Homework 02: Grade Calculator
 *             Process an array of students, compute average / highest /
 *             lowest / letter grade, sort by average and print a ranked table.
 */

// ---------------------------------------------------------------
// Data: indexed array of associative arrays.
// Each student has a name (string) and scores (indexed array, 0-100).
// The last three students are the edge cases from the brief.
// ---------------------------------------------------------------
$students = [
    ["name" => "Nguyen Van An",   "scores" => [85, 92, 78, 90]],
    ["name" => "Tran Thi Binh",   "scores" => [72, 65, 80, 70]],
    ["name" => "Le Hoang Chi",    "scores" => [55, 60, 48, 62]],
    ["name" => "Pham Minh Duc",   "scores" => [88, 79, 91, 84, 95]],
    ["name" => "Hoang Thu Ha",    "scores" => [64, 58, 70, 66]],
    ["name" => "Vu Quoc Khanh",   "scores" => [75, 75, 75, 75]],    // edge case: identical scores
    ["name" => "Do Thanh Lam",    "scores" => [0, 45, 52, 38]],     // edge case: contains a 0
    ["name" => "Bui Ngoc Mai",    "scores" => [100, 100, 100, 100]], // edge case: perfect 100s
];

// ---------------------------------------------------------------
// Functions
// ---------------------------------------------------------------

/**
 * Average of an array of scores, rounded to 1 decimal place.
 * Uses a classic for loop (required by the brief).
 */
function calculateAverage(array $scores): float
{
    $count = count($scores);
    if ($count === 0) {
        return 0.0; // avoid division by zero for an empty list
    }

    $total = 0;
    for ($i = 0; $i < $count; $i++) {
        $total += $scores[$i];
    }

    return round($total / $count, 1);
}

/**
 * Highest score, found with foreach (no max() so the logic is visible).
 */
function findHighest(array $scores): int
{
    $highest = $scores[0];
    foreach ($scores as $score) {
        if ($score > $highest) {
            $highest = $score;
        }
    }
    return $highest;
}

/**
 * Lowest score, found with foreach.
 */
function findLowest(array $scores): int
{
    $lowest = $scores[0];
    foreach ($scores as $score) {
        if ($score < $lowest) {
            $lowest = $score;
        }
    }
    return $lowest;
}

/**
 * Letter grade from an average: A 90-100, B 80-89, C 70-79, D 60-69, F < 60.
 */
function assignGrade(float $average): string
{
    if ($average >= 90) {
        return "A";
    } elseif ($average >= 80) {
        return "B";
    } elseif ($average >= 70) {
        return "C";
    } elseif ($average >= 60) {
        return "D";
    } else {
        return "F";
    }
}

// ---------------------------------------------------------------
// Process every student into a result row
// ---------------------------------------------------------------
$results = [];
foreach ($students as $student) {
    $average = calculateAverage($student["scores"]);

    $results[] = [
        "name"    => $student["name"],
        "scores"  => $student["scores"],
        "average" => $average,
        "highest" => findHighest($student["scores"]),
        "lowest"  => findLowest($student["scores"]),
        "grade"   => assignGrade($average),
    ];
}

// Sort by average, highest first. The spaceship operator returns -1, 0 or 1.
usort($results, function ($a, $b) {
    return $b["average"] <=> $a["average"];
});

// Give ranks. Students with the same average share the same rank (1, 2, 2, 4 ...).
$previousAverage = null;
$previousRank    = 0;
foreach ($results as $position => $row) {
    if ($row["average"] === $previousAverage) {
        $results[$position]["rank"] = $previousRank;
    } else {
        $results[$position]["rank"] = $position + 1;
        $previousRank = $position + 1;
    }
    $previousAverage = $row["average"];
}

// Small class summary under the table
$classAverage = calculateAverage(array_column($results, "average"));
$gradeCount   = ["A" => 0, "B" => 0, "C" => 0, "D" => 0, "F" => 0];
foreach ($results as $row) {
    $gradeCount[$row["grade"]]++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade Calculator</title>
    <style>
        body { font-family: "Segoe UI", Arial, sans-serif; max-width: 900px; margin: 40px auto; padding: 0 16px; color: #343a40; }
        h1 { color: #1864ab; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #dee2e6; padding: 10px 12px; text-align: center; }
        th { background: #1864ab; color: #fff; }
        tbody tr:nth-child(even) { background: #f8f9fa; }
        td.name { text-align: left; }
        .grade { font-weight: bold; color: #fff; border-radius: 4px; padding: 3px 10px; }
        .grade-A { background: #2f9e44; }
        .grade-B { background: #1c7ed6; }
        .grade-C { background: #f59f00; }
        .grade-D { background: #e8590c; }
        .grade-F { background: #e03131; }
        .summary { margin-top: 20px; background: #f1f3f5; padding: 12px 18px; border-radius: 6px; }
    </style>
</head>
<body>
    <h1>Grade Calculator</h1>
    <p><?= count($results) ?> students, sorted by average (highest first).</p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Name</th>
                    <th>Scores</th>
                    <th>Average</th>
                    <th>Highest</th>
                    <th>Lowest</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?= $row["rank"] ?></td>
                        <td class="name"><?= htmlspecialchars($row["name"]) ?></td>
                        <td><?= implode(", ", $row["scores"]) ?></td>
                        <td><?= number_format($row["average"], 1) ?></td>
                        <td><?= $row["highest"] ?></td>
                        <td><?= $row["lowest"] ?></td>
                        <td><span class="grade grade-<?= $row["grade"] ?>"><?= $row["grade"] ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="summary">
        <strong>Class average:</strong> <?= number_format($classAverage, 1) ?><br>
        <strong>Grade distribution:</strong>
        <?php foreach ($gradeCount as $letter => $count): ?>
            <?= $letter ?>: <?= $count ?>&nbsp;&nbsp;
        <?php endforeach; ?>
    </div>
</body>
</html>
