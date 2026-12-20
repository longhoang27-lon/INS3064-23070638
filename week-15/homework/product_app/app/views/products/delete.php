<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: Product Management - delete product confirmation (GET shows it, POST deletes)
 */
?>
<div class="card confirm-box">
    <h1>Delete product?</h1>
    <?php if (image_url($product['image'])): ?>
        <img src="<?= e(image_url($product['image'])) ?>" alt="<?= e($product['name']) ?>" class="preview">
    <?php endif; ?>
    <table class="details">
        <tr><th>Name</th><td><?= e($product['name']) ?></td></tr>
        <tr><th>Price</th><td><?= e(money($product['price'])) ?></td></tr>
        <tr><th>Category</th><td><?= e($product['category_name'] ?? 'Uncategorized') ?></td></tr>
    </table>
    <p class="warning-text">This cannot be undone. The image file is deleted too.</p>

    <form method="post" action="<?= e(url('products/delete')) ?>">
        <?= \App\Core\Csrf::field() ?>
        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
        <div class="form-actions">
            <button type="submit" class="btn btn-red">Yes, delete</button>
            <a href="<?= e(url('products')) ?>" class="btn btn-grey">No, go back</a>
        </div>
    </form>
</div>
