<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-15
 * Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - edit form view
 *             The form posts to route "update"; the id travels in a hidden field.
 */
$submitLabel = 'Update contact';
?>
<div class="card">
    <h1>Edit Contact</h1>
    <p class="muted">Created <?= e(date('d M Y, H:i', strtotime($contact['created_at']))) ?>
        &middot; last updated <?= e(date('d M Y, H:i', strtotime($contact['updated_at']))) ?></p>

    <?php if (!empty($errors)): ?>
        <div class="flash flash-error">Please fix the errors below.</div>
    <?php endif; ?>

    <form method="post" action="index.php?route=update" novalidate>
        <input type="hidden" name="id" value="<?= (int) $contact['id'] ?>">
        <?php require __DIR__ . '/_form.php'; ?>
    </form>
</div>
