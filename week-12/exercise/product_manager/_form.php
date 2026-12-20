<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 12 - Exercise 12 - form fields shared by create.php and edit.php
 *             Needs $old, $categories and optional $currentImage.
 */
?>
<label>Name <input type="text" name="name" value="<?= e($old['name']) ?>" required></label>

<label>Category
    <select name="category_id" required>
        <option value="">-- Choose --</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= (string) $old['category_id'] === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
    </select>
</label>

<label>Price <input type="number" step="0.01" min="0.01" name="price" value="<?= e($old['price']) ?>" required></label>
<label>Stock <input type="number" min="0" name="stock" value="<?= e($old['stock']) ?>" required></label>
<label>Description <textarea name="description" rows="3"><?= e($old['description']) ?></textarea></label>

<?php if (!empty($currentImage)): ?>
    <p>Current image:<br><img src="uploads/<?= e($currentImage) ?>" alt="Current image" class="preview"></p>
<?php endif; ?>
<label>Image <small>(JPG, PNG, GIF or WEBP, max 2 MB<?= !empty($currentImage) ? ' — leave empty to keep the current one' : '' ?>)</small>
    <input type="file" name="image" accept="image/*">
</label>
