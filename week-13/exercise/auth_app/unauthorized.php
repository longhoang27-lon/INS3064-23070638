<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 13 - Exercise 13 (C, bonus) - 403 page for users without permission
 */

require_once __DIR__ . '/config.php';
http_response_code(403);

$pageTitle = '403 Forbidden';
require __DIR__ . '/includes/header.php';
?>
<div class="box error-box">
    <h1>403 Forbidden</h1>
    <p>You do not have permission to open this page.</p>
    <a href="dashboard.php" class="btn">Back to the dashboard</a>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
