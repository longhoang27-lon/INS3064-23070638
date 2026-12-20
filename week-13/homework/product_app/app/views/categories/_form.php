<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 13 - Homework 13: Product Management - category form fields shared by create and edit
 */
?>
<div class="field">
    <label for="name">Name <span class="required">*</span></label>
    <input type="text" id="name" name="name" maxlength="100" required
           value="<?= e($category['name']) ?>" class="<?= isset($errors['name']) ? 'invalid' : '' ?>">
    <?php if (isset($errors['name'])): ?><div class="error-text"><?= e($errors['name']) ?></div><?php endif; ?>
</div>

<div class="field">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="3" maxlength="1000"
              class="<?= isset($errors['description']) ? 'invalid' : '' ?>"><?= e($category['description'] ?? '') ?></textarea>
    <?php if (isset($errors['description'])): ?><div class="error-text"><?= e($errors['description']) ?></div><?php endif; ?>
</div>
