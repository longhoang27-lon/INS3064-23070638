<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 01 - Exercise C (bonus): "Time-based Greeting"
 *             Choose a greeting and a background colour from the current hour.
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// For testing, an hour can be passed in the URL, e.g. greeting.php?hour=20
if (isset($_GET['hour']) && ctype_digit($_GET['hour']) && (int) $_GET['hour'] <= 23) {
    $hour = (int) $_GET['hour'];
} else {
    // date("G") returns the hour in 24-hour format without a leading zero (0-23)
    $hour = (int) date("G");
}

// Pick the greeting and colour for each part of the day
if ($hour >= 5 && $hour < 12) {
    $greeting   = "Good Morning! ☀️";
    $background = "#ffe066"; // yellow
    $textColor  = "#333333";
} elseif ($hour >= 12 && $hour < 18) {
    $greeting   = "Good Afternoon! 🌤️";
    $background = "#ffa94d"; // orange
    $textColor  = "#333333";
} elseif ($hour >= 18 && $hour < 22) {
    $greeting   = "Good Evening! 🌅";
    $background = "#7b2cbf"; // purple
    $textColor  = "#ffffff";
} else {
    // 22:00 - 4:59
    $greeting   = "Good Night! 🌙";
    $background = "#14213d"; // dark blue
    $textColor  = "#ffffff";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time-based Greeting</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, Helvetica, sans-serif;
            background: <?php echo $background; ?>;
            color: <?php echo $textColor; ?>;
            text-align: center;
        }
        h1 { font-size: 3em; margin-bottom: 10px; }
        p  { font-size: 1.2em; }
    </style>
</head>
<body>
    <div>
        <h1><?php echo $greeting; ?></h1>
        <p>The current hour is <strong><?php echo $hour; ?></strong> (24-hour format).</p>
        <p>Current time: <?php echo date("H:i"); ?></p>
    </div>
</body>
</html>
