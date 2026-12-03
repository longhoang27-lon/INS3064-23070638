<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 03 - Homework 03: Registration + Survey (page 2 of 3)
 *             Only reachable after registration. Saves the survey answers
 *             into the same session and moves on to summary.php.
 */
session_start();

// Guard: no registration data in the session -> back to page 1
if (!isset($_SESSION["registration"])) {
    header("Location: register.php");
    exit;
}

$languages = ["PHP", "JavaScript", "Python", "Java", "C++", "Other"];
$levels    = ["Beginner", "Intermediate", "Advanced"];
$interestOptions = ["Web Development", "Mobile Apps", "Data Science", "Cybersecurity", "AI/ML", "Game Development"];

$language  = "";
$level     = "";
$interests = [];
$errors    = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $language  = $_POST["language"] ?? "";
    $level     = $_POST["level"] ?? "";
    $interests = $_POST["interests"] ?? [];

    // Checkboxes arrive as an array; anything else is treated as "nothing chosen"
    if (!is_array($interests)) {
        $interests = [];
    }

    if (!in_array($language, $languages, true)) {
        $errors["language"] = "Please choose your favorite programming language.";
    }
    if (!in_array($level, $levels, true)) {
        $errors["level"] = "Please choose your experience level.";
    }

    // Keep only values from our list, then require at least one
    $interests = array_values(array_intersect($interests, $interestOptions));
    if (count($interests) === 0) {
        $errors["interests"] = "Please select at least one interest.";
    }

    if (empty($errors)) {
        // Merge the survey answers into the existing session
        $_SESSION["survey"] = [
            "language"  => $language,
            "level"     => $level,
            "interests" => $interests,
        ];

        header("Location: summary.php");
        exit;
    }
} elseif (isset($_SESSION["survey"])) {
    $language  = $_SESSION["survey"]["language"];
    $level     = $_SESSION["survey"]["level"];
    $interests = $_SESSION["survey"]["interests"];
}

$name = $_SESSION["registration"]["full_name"];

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
    <title>Survey</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <div class="steps">1. Register &rarr; <span class="active">2. Survey</span> &rarr; 3. Summary</div>
        <h1>Hi <?= e($name) ?>, a quick survey</h1>

        <form method="post" action="survey.php">
            <div class="field">
                <label class="title" for="language">Favorite Programming Language</label>
                <select id="language" name="language" class="<?= isset($errors["language"]) ? "invalid" : "" ?>">
                    <option value="">-- Choose one --</option>
                    <?php foreach ($languages as $option): ?>
                        <option value="<?= e($option) ?>" <?= $language === $option ? "selected" : "" ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors["language"])): ?><div class="error"><?= e($errors["language"]) ?></div><?php endif; ?>
            </div>

            <div class="field">
                <span class="title" style="font-weight:bold;">Experience Level</span>
                <div class="options">
                    <?php foreach ($levels as $option): ?>
                        <label><input type="radio" name="level" value="<?= $option ?>" <?= $level === $option ? "checked" : "" ?>> <?= $option ?></label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors["level"])): ?><div class="error"><?= e($errors["level"]) ?></div><?php endif; ?>
            </div>

            <div class="field">
                <span class="title" style="font-weight:bold;">Interests (choose at least one)</span>
                <div class="options column">
                    <?php foreach ($interestOptions as $option): ?>
                        <label>
                            <!-- name="interests[]" makes PHP collect the ticked boxes into an array -->
                            <input type="checkbox" name="interests[]" value="<?= e($option) ?>"
                                <?= in_array($option, $interests, true) ? "checked" : "" ?>> <?= e($option) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors["interests"])): ?><div class="error"><?= e($errors["interests"]) ?></div><?php endif; ?>
            </div>

            <a href="register.php" class="btn grey">&larr; Back</a>
            <button type="submit" class="btn">See Summary &rarr;</button>
        </form>
    </div>
</body>
</html>
