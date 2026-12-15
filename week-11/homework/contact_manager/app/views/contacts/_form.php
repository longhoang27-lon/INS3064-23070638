<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-15
 * Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - shared form fields
 *             Used by create.php and edit.php. Receives: $contact, $errors, $groups, $submitLabel
 */
?>
<div class="field">
    <label for="name">Name <span class="required">*</span></label>
    <input type="text" id="name" name="name" maxlength="100" required
           value="<?= e($contact['name']) ?>" class="<?= isset($errors['name']) ? 'invalid' : '' ?>">
    <?php if (isset($errors['name'])): ?><div class="error-text"><?= e($errors['name']) ?></div><?php endif; ?>
</div>

<div class="field">
    <label for="email">Email <span class="required">*</span></label>
    <input type="email" id="email" name="email" maxlength="150" required
           value="<?= e($contact['email']) ?>" class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
    <?php if (isset($errors['email'])): ?><div class="error-text"><?= e($errors['email']) ?></div><?php endif; ?>
</div>

<div class="field">
    <label for="phone">Phone</label>
    <input type="text" id="phone" name="phone" maxlength="20" placeholder="0912 345 678"
           value="<?= e($contact['phone']) ?>" class="<?= isset($errors['phone']) ? 'invalid' : '' ?>">
    <?php if (isset($errors['phone'])): ?><div class="error-text"><?= e($errors['phone']) ?></div><?php endif; ?>
</div>

<div class="field">
    <label for="group_name">Group</label>
    <select id="group_name" name="group_name">
        <?php foreach ($groups as $group): ?>
            <option value="<?= e($group) ?>" <?= $contact['group_name'] === $group ? 'selected' : '' ?>><?= e($group) ?></option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['group_name'])): ?><div class="error-text"><?= e($errors['group_name']) ?></div><?php endif; ?>
</div>

<div class="field">
    <label for="notes">Notes</label>
    <textarea id="notes" name="notes" rows="4"><?= e($contact['notes']) ?></textarea>
</div>

<div class="form-actions">
    <button type="submit" class="btn"><?= e($submitLabel) ?></button>
    <a href="index.php" class="btn btn-grey">Cancel</a>
</div>
