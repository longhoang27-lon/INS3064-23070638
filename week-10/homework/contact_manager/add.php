<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-03
 * Task:       Week 10 - Homework 10: Contact Manager - add a contact
 *             Server-side validation, sticky form, prepared INSERT,
 *             redirect with a flash message on success.
 */
require 'config.php';

// Empty form for the first visit
$contact = ['name' => '', 'email' => '', 'phone' => '', 'group_name' => 'General', 'notes' => ''];
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$contact, $errors] = validateContact($pdo, $_POST);

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO contacts (name, email, phone, group_name, notes)
             VALUES (:name, :email, :phone, :group_name, :notes)'
        );
        $stmt->execute([
            ':name'       => $contact['name'],
            ':email'      => $contact['email'],
            ':phone'      => $contact['phone'] === '' ? null : $contact['phone'],
            ':group_name' => $contact['group_name'],
            ':notes'      => $contact['notes'] === '' ? null : $contact['notes'],
        ]);

        redirect('index.php', 'Contact added successfully!');
    }
}

$pageTitle   = 'Add Contact';
$submitLabel = 'Save contact';
include 'header.php';
?>

<div class="card">
    <h1>Add New Contact</h1>

    <?php if (!empty($errors)): ?>
        <div class="flash flash-error">Please fix the errors below.</div>
    <?php endif; ?>

    <form method="post" action="add.php" novalidate>
        <?php include 'form.php'; ?>
    </form>
</div>

<?php include 'footer.php'; ?>
