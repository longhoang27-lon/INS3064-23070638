<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 12 - Homework 12: Product Management - product form fields shared by create and edit
 *             enctype=multipart/form-data is required for file uploads.
 */
?>
<div class="field">
    <label for="name">Name <span class="required">*</span></label>
    <input type="text" id="name" name="name" maxlength="200" required
           value="<?= e($product['name']) ?>" class="<?= isset($errors['name']) ? 'invalid' : '' ?>">
    <?php if (isset($errors['name'])): ?><div class="error-text"><?= e($errors['name']) ?></div><?php endif; ?>
</div>

<div class="field-row">
    <div class="field">
        <label for="price">Price (USD) <span class="required">*</span></label>
        <input type="number" id="price" name="price" step="0.01" min="0.01" required
               value="<?= e($product['price']) ?>" class="<?= isset($errors['price']) ? 'invalid' : '' ?>">
        <?php if (isset($errors['price'])): ?><div class="error-text"><?= e($errors['price']) ?></div><?php endif; ?>
    </div>

    <div class="field">
        <label for="category_id">Category <span class="required">*</span></label>
        <select id="category_id" name="category_id" required class="<?= isset($errors['category_id']) ? 'invalid' : '' ?>">
            <option value="">-- Choose a category --</option>
            <?php foreach ($categories as $id => $name): ?>
                <option value="<?= (int) $id ?>" <?= (string) $product['category_id'] === (string) $id ? 'selected' : '' ?>><?= e($name) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['category_id'])): ?><div class="error-text"><?= e($errors['category_id']) ?></div><?php endif; ?>
    </div>
</div>

<div class="field">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" maxlength="2000"
              class="<?= isset($errors['description']) ? 'invalid' : '' ?>"><?= e($product['description']) ?></textarea>
    <?php if (isset($errors['description'])): ?><div class="error-text"><?= e($errors['description']) ?></div><?php endif; ?>
</div>

<div class="field">
    <label for="image">Image <span class="muted">(JPG, PNG or GIF, max 2 MB<?= !empty($product['image']) ? ' — leave empty to keep the current image' : '' ?>)</span></label>
    <?php if (!empty($product['image'])): ?>
        <img src="<?= e(image_url($product['image'])) ?>" alt="Current image of <?= e($product['name']) ?>" class="preview">
    <?php endif; ?>
    <!-- MAX_FILE_SIZE lets PHP stop a too-big file early; the real check is in ImageUpload -->
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= \App\Core\ImageUpload::MAX_SIZE ?>">
    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif"
           class="<?= isset($errors['image']) ? 'invalid' : '' ?>">
    <?php if (isset($errors['image'])): ?><div class="error-text"><?= e($errors['image']) ?></div><?php endif; ?>
</div>
