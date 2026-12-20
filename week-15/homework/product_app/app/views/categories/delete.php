<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: Product Management - delete category confirmation
 *             Explains the foreign key rule: products are kept, category_id -> NULL.
 */
?>
<div class="card confirm-box">
    <h1>Delete category?</h1>
    <table class="details">
        <tr><th>Name</th><td><?= e($category['name']) ?></td></tr>
        <tr><th>Description</th><td><?= e($category['description'] ?? '—') ?></td></tr>
        <tr><th>Products</th><td><?= (int) $productCount ?></td></tr>
    </table>

    <?php if ($productCount > 0): ?>
        <p class="warning-text">
            This category has <?= (int) $productCount ?> product(s). They will NOT be deleted:
            the foreign key uses ON DELETE SET NULL, so they become "Uncategorized".
        </p>
    <?php else: ?>
        <p>No products use this category.</p>
    <?php endif; ?>

    <form method="post" action="<?= e(url('categories/delete')) ?>">
        <?= \App\Core\Csrf::field() ?>
        <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
        <div class="form-actions">
            <button type="submit" class="btn btn-red">Yes, delete</button>
            <a href="<?= e(url('categories')) ?>" class="btn btn-grey">No, go back</a>
        </div>
    </form>
</div>
