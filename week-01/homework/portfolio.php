<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 01 - Homework 01: Personal Portfolio
 *             Every piece of personal data lives in a PHP variable and is
 *             printed into the HTML with echo or the short tag <?= ?>.
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// ---- Basic information ----
$firstName = "Long";
$lastName  = "Pham Hoang";
$fullName  = $lastName . " " . $firstName;          // concatenation #1
$studentId = "23070638";
$school    = "VNU International School";
$github    = "https://github.com/longhoang27-lon";

// Bio built with string interpolation (#2)
$bio = "Hi, I am $firstName, a student at $school (ID $studentId). "
     . "I enjoy turning ideas into small websites and I am learning PHP and MySQL in INS3064. "
     . "My goal is to become a full-stack web developer.";

// Initials for the profile photo placeholder
$initials = substr($firstName, 0, 1) . substr($lastName, 0, 1);

// ---- Education (indexed array of associative arrays) ----
$education = [
    [
        "school" => "VNU International School - Vietnam National University, Hanoi",
        "degree" => "Bachelor's programme (Information Technology field)",
        "years"  => "2023 - present",
    ],
    [
        "school" => "Upper secondary school",
        "degree" => "High school diploma - Natural Sciences track",
        "years"  => "2020 - 2023",
    ],
];

// ---- Skills: name => level ----
$skills = [
    "HTML & CSS"  => "Intermediate",
    "PHP"         => "Intermediate",
    "MySQL / SQL" => "Intermediate",
    "JavaScript"  => "Beginner",
    "Git & GitHub"=> "Beginner",
];

// Bar width for each level so the skills look like a progress bar
$levelWidth = [
    "Beginner"     => 35,
    "Intermediate" => 65,
    "Advanced"     => 90,
];

// ---- Hobbies ----
$hobbies = ["Playing football", "Football video games", "Learning English for IELTS", "Editing short videos"];

// ---- Last updated timestamp ----
$lastUpdated = date('d M Y, H:i');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $fullName ?> - Portfolio</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f3f5f9;
            color: #2b2d42;
            line-height: 1.6;
        }
        header {
            background: linear-gradient(135deg, #1d3557, #457b9d);
            color: #fff;
            padding: 40px 16px;
            text-align: center;
        }
        .avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 12px;
            background: #a8dadc;
            color: #1d3557;
            font-size: 44px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 4px solid #fff;
        }
        header h1 { margin: 0; }
        header p  { margin: 4px 0; opacity: 0.9; }
        main {
            max-width: 860px;
            margin: 0 auto;
            padding: 24px 16px 40px;
        }
        section {
            background: #fff;
            border-radius: 10px;
            padding: 20px 24px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
        h2 {
            margin-top: 0;
            color: #1d3557;
            border-bottom: 2px solid #e63946;
            display: inline-block;
            padding-bottom: 4px;
        }
        .edu-item { margin-bottom: 12px; }
        .edu-item strong { display: block; }
        .edu-item span { color: #6c757d; font-size: 0.9em; }
        .skill { margin-bottom: 12px; }
        .skill-head { display: flex; justify-content: space-between; font-size: 0.95em; }
        .bar { background: #e9ecef; border-radius: 6px; height: 10px; overflow: hidden; }
        .bar div { background: #457b9d; height: 100%; }
        .hobbies { display: flex; flex-wrap: wrap; gap: 8px; list-style: none; padding: 0; }
        .hobbies li { background: #a8dadc; color: #1d3557; padding: 6px 14px; border-radius: 20px; }
        footer { text-align: center; color: #6c757d; font-size: 0.85em; padding-bottom: 24px; }
        a { color: #457b9d; }
    </style>
</head>
<body>
    <header>
        <!-- Profile photo placeholder: a circle with my initials -->
        <div class="avatar" title="Profile photo placeholder"><?= $initials ?></div>
        <h1><?= $fullName ?></h1>
        <p>Student ID: <?= $studentId ?></p>
        <p><?php echo "Student at " . $school; ?></p>
    </header>

    <main>
        <section>
            <h2>About Me</h2>
            <p><?= $bio ?></p>
            <p>GitHub: <a href="<?= $github ?>"><?= $github ?></a></p>
        </section>

        <section>
            <h2>Education</h2>
            <?php foreach ($education as $item): ?>
                <div class="edu-item">
                    <strong><?= $item["school"] ?></strong>
                    <?= $item["degree"] ?><br>
                    <span><?= $item["years"] ?></span>
                </div>
            <?php endforeach; ?>
        </section>

        <section>
            <h2>Skills</h2>
            <?php foreach ($skills as $skill => $level): ?>
                <div class="skill">
                    <div class="skill-head">
                        <span><?= $skill ?></span>
                        <span><?= $level ?></span>
                    </div>
                    <div class="bar"><div style="width: <?= $levelWidth[$level] ?>%;"></div></div>
                </div>
            <?php endforeach; ?>
        </section>

        <section>
            <h2>Hobbies</h2>
            <ul class="hobbies">
                <?php foreach ($hobbies as $hobby): ?>
                    <li><?= $hobby ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>

    <footer>
        <?php echo "Last updated: $lastUpdated"; ?>
        &middot; <?= count($skills) ?> skills &middot; <?= count($hobbies) ?> hobbies
    </footer>
</body>
</html>
