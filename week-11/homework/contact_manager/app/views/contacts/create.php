<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-15
 * Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - create form view
 *             The form posts to route "store".
 */
$submitLabel = 'Save contact';
?>
<div class="card">
    <h1>Add New Contact</h1>

    <?php if (!empty($errors)): ?>
        <div class="flash flash-error">Please fix the errors below.</div>
    <?php endif; ?>

    <form method="post" action="index.php?route=store" novalidate>
        <?php require __DIR__ . '/_form.php'; ?>
    </form>
</div>
