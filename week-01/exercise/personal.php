<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 01 - Exercise B: "Personal Info Page"
 *             Embed PHP variables, an array and date() inside an HTML5 page.
 */

// Personal data kept in PHP variables
$name    = "Pham Hoang Long";
$age     = 21;
$major   = "Multimedia Design and Web Development (INS3064)";
$hobbies = ["Playing football", "Listening to music", "Watching films", "Learning English"];

// Set the timezone so date() shows Vietnam time
date_default_timezone_set('Asia/Ho_Chi_Minh');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Info</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #eef2f7;
            margin: 0;
            padding: 40px 16px;
        }
        .card {
            max-width: 520px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 10px;
            padding: 24px 32px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        h1 { color: #1f4e79; margin-top: 0; }
        .label { font-weight: bold; color: #555; }
        ul { padding-left: 20px; }
        li { margin-bottom: 4px; }
        .time { margin-top: 20px; font-size: 0.9em; color: #777; }
    </style>
</head>
<body>
    <div class="card">
        <h1>My Personal Info</h1>

        <section>
            <p><span class="label">Name:</span> <?php echo $name; ?></p>
            <p><span class="label">Age:</span> <?php echo $age; ?></p>
            <p><span class="label">Major:</span> <?php echo $major; ?></p>

            <p class="label">Hobbies:</p>
            <ul>
                <?php foreach ($hobbies as $hobby) { ?>
                    <li><?php echo $hobby; ?></li>
                <?php } ?>
            </ul>
        </section>

        <!-- date() formats the current server date and time -->
        <p class="time">
            Today is <?php echo date("l, d F Y"); ?>
            and the time is <?php echo date("H:i:s"); ?>.
        </p>
    </div>
</body>
</html>
