<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 10 - Homework 10: Contact Manager - edit a contact
 *             Loads the contact by ?id=, pre-fills the form, validates like add.php
 *             (email must be unique among the OTHER contacts) and runs a prepared UPDATE.
 */
require 'config.php';

$id       = getIdFromQuery();
$existing = $id !== null ? findContact($pdo, $id) : null;
$errors   = [];

if ($existing === null) {
    // Unknown id: friendly message instead of an empty form
    $pageTitle = 'Contact not found';
    include 'header.php';
    ?>
    <div class="card">
        <h1>Contact not found</h1>
        <p>The contact you are looking for does not exist or has been deleted.</p>
        <a href="index.php" class="btn">&larr; Back to contacts</a>
    </div>
    <?php
    include 'footer.php';
    exit;
}

$contact = $existing;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$contact, $errors] = validateContact($pdo, $_POST, $id);

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'UPDATE contacts
             SET name = :name, email = :email, phone = :phone,
                 group_name = :group_name, notes = :notes
             WHERE id = :id'
        );
        $stmt->execute([
            ':name'       => $contact['name'],
            ':email'      => $contact['email'],
            ':phone'      => $contact['phone'] === '' ? null : $contact['phone'],
            ':group_name' => $contact['group_name'],
            ':notes'      => $contact['notes'] === '' ? null : $contact['notes'],
            ':id'         => $id,
        ]);

        redirect('index.php', 'Contact updated successfully!');
    }
}

// NULL columns become empty strings for the form
$contact = array_map(fn($value) => $value ?? '', $contact);

$pageTitle   = 'Edit Contact';
$submitLabel = 'Update contact';
include 'header.php';
?>

<div class="card">
    <h1>Edit Contact</h1>
    <p class="muted">Created <?= e(date('d M Y, H:i', strtotime($existing['created_at']))) ?>
        &middot; last updated <?= e(date('d M Y, H:i', strtotime($existing['updated_at']))) ?></p>

    <?php if (!empty($errors)): ?>
        <div class="flash flash-error">Please fix the errors below.</div>
    <?php endif; ?>

    <form method="post" action="edit.php?id=<?= (int) $id ?>" novalidate>
        <?php include 'form.php'; ?>
    </form>
</div>

<?php include 'footer.php'; ?>
