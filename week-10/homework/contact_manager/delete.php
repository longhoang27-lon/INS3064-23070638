<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 10 - Homework 10: Contact Manager - delete a contact
 *             GET  delete.php?id=N  -> confirmation page with the contact's details
 *             POST delete.php       -> the DELETE really happens (prepared statement)
 *             A link alone can never delete data.
 */
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($id === false || $id === null) {
        redirect('index.php', 'Invalid contact id.', 'error');
    }

    $contact = findContact($pdo, $id);
    if ($contact === null) {
        redirect('index.php', 'That contact was already deleted.', 'warning');
    }

    $stmt = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
    $stmt->execute([':id' => $id]);

    redirect('index.php', 'Contact "' . $contact['name'] . '" deleted successfully!');
}

// GET: show the confirmation page
$id      = getIdFromQuery();
$contact = $id !== null ? findContact($pdo, $id) : null;

$pageTitle = $contact === null ? 'Contact not found' : 'Delete Contact';
include 'header.php';
?>

<?php if ($contact === null): ?>
    <div class="card">
        <h1>Contact not found</h1>
        <p>The contact you want to delete does not exist.</p>
        <a href="index.php" class="btn">&larr; Back to contacts</a>
    </div>
<?php else: ?>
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

        <form method="post" action="delete.php" class="form-actions">
            <input type="hidden" name="id" value="<?= (int) $contact['id'] ?>">
            <button type="submit" class="btn btn-red">Yes, delete</button>
            <a href="index.php" class="btn btn-grey">No, go back</a>
        </form>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>
