<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-15
 * Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - delete confirmation view
 *             Only the POST form below really deletes the contact.
 */
?>
<div class="card confirm-box">
    <h1>Delete contact</h1>
    <p class="warning-text">Are you sure you want to delete this contact?</p>

    <table class="details">
        <tr><th>Name</th><td><?= e($contact['name']) ?></td></tr>
        <tr><th>Email</th><td><?= e($contact['email'] ?? '') ?></td></tr>
        <tr><th>Phone</th><td><?= e($contact['phone'] ?? '') ?></td></tr>
        <tr><th>Group</th><td><?= e($contact['group_name'] ?? 'General') ?></td></tr>
        <tr><th>Notes</th><td><?= nl2br(e($contact['notes'] ?? '')) ?></td></tr>
    </table>

    <form method="post" action="index.php?route=delete" class="form-actions">
        <input type="hidden" name="id" value="<?= (int) $contact['id'] ?>">
        <button type="submit" class="btn btn-red">Yes, delete</button>
        <a href="index.php" class="btn btn-grey">No, go back</a>
    </form>
</div>
