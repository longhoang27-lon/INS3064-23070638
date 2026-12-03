<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 03 - Exercise A: "Contact Form"
 *             POST form that validates name, email, phone and message.
 */

// Default values so the form is empty on the first visit
$name    = "";
$email   = "";
$phone   = "";
$message = "";
$errors  = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Read and trim every field
    $name    = trim($_POST["name"] ?? "");
    $email   = trim($_POST["email"] ?? "");
    $phone   = trim($_POST["phone"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Full name: required, at least 2 characters
    if ($name === "") {
        $errors["name"] = "Full name is required.";
    } elseif (mb_strlen($name) < 2) {
        $errors["name"] = "Full name must be at least 2 characters.";
    }

    // Email: required and must be a valid format
    if ($email === "") {
        $errors["email"] = "Email is required.";
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors["email"] = "Please enter a valid email address.";
    }

    // Phone: required, digits only, 10-11 characters (Vietnamese format)
    if ($phone === "") {
        $errors["phone"] = "Phone number is required.";
    } elseif (!preg_match('/^[0-9]{10,11}$/', $phone)) {
        $errors["phone"] = "Phone number must contain 10-11 digits only.";
    }

    // Message: required, at least 10 characters
    if ($message === "") {
        $errors["message"] = "Message is required.";
    } elseif (mb_strlen($message) < 10) {
        $errors["message"] = "Message must be at least 10 characters.";
    }

    $success = empty($errors);
}

// Short helper so the HTML below stays readable
function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto; padding: 0 16px; color: #333; }
        label { display: block; font-weight: bold; margin-top: 14px; }
        input, textarea { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        textarea { height: 110px; resize: vertical; }
        .invalid { border-color: #e03131; }
        .field-error { color: #e03131; font-size: 0.85em; }
        button { margin-top: 18px; padding: 10px 22px; background: #1c7ed6; color: #fff; border: 0; border-radius: 4px; cursor: pointer; }
        .box { padding: 14px 18px; border-radius: 6px; margin-bottom: 16px; }
        .success { background: #d3f9d8; border: 1px solid #2f9e44; }
        .errors  { background: #ffe3e3; border: 1px solid #e03131; }
    </style>
</head>
<body>
    <h1>Contact Us</h1>

    <?php if ($success): ?>
        <div class="box success">
            <strong>Thank you! Your message has been sent.</strong>
            <p>Name: <?= e($name) ?><br>
               Email: <?= e($email) ?><br>
               Phone: <?= e($phone) ?><br>
               Message: <?= nl2br(e($message)) ?></p>
        </div>
    <?php elseif (!empty($errors)): ?>
        <div class="box errors">
            <strong>Please fix the following errors:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e($_SERVER["PHP_SELF"]) ?>" novalidate>
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="<?= e($name) ?>"
               class="<?= isset($errors["name"]) ? "invalid" : "" ?>">
        <?php if (isset($errors["name"])): ?><div class="field-error"><?= e($errors["name"]) ?></div><?php endif; ?>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>"
               class="<?= isset($errors["email"]) ? "invalid" : "" ?>">
        <?php if (isset($errors["email"])): ?><div class="field-error"><?= e($errors["email"]) ?></div><?php endif; ?>

        <label for="phone">Phone Number</label>
        <input type="text" id="phone" name="phone" value="<?= e($phone) ?>" placeholder="0912345678"
               class="<?= isset($errors["phone"]) ? "invalid" : "" ?>">
        <?php if (isset($errors["phone"])): ?><div class="field-error"><?= e($errors["phone"]) ?></div><?php endif; ?>

        <label for="message">Message</label>
        <textarea id="message" name="message"
                  class="<?= isset($errors["message"]) ? "invalid" : "" ?>"><?= e($message) ?></textarea>
        <?php if (isset($errors["message"])): ?><div class="field-error"><?= e($errors["message"]) ?></div><?php endif; ?>

        <button type="submit">Send Message</button>
    </form>
</body>
</html>
