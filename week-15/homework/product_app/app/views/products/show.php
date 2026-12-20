<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: Product Management - product detail page
 */
?>
<div class="card detail">
    <div class="detail-image">
        <?php if (image_url($product['image'])): ?>
            <img src="<?= e(image_url($product['image'])) ?>" alt="<?= e($product['name']) ?>">
        <?php else: ?>
            <span class="no-image big">No image</span>
        <?php endif; ?>
    </div>
    <div class="detail-info">
        <h1><?= e($product['name']) ?></h1>
        <p class="price big-price"><?= e(money($product['price'])) ?></p>
        <p>Category: <?= $product['category_name'] === null ? '<span class="tag tag-none">Uncategorized</span>' : '<span class="tag">' . e($product['category_name']) . '</span>' ?></p>
        <p><?= nl2br(e($product['description'] ?? 'No description.')) ?></p>
        <p class="muted">
            Created <?= e(date('d M Y, H:i', strtotime($product['created_at']))) ?> ·
            Updated <?= e(date('d M Y, H:i', strtotime($product['updated_at']))) ?>
        </p>
        <div class="form-actions">
            <a href="<?= e(url('products/edit', ['id' => $product['id']])) ?>" class="btn btn-grey">Edit</a>
            <a href="<?= e(url('products/delete', ['id' => $product['id']])) ?>" class="btn btn-red">Delete</a>
            <a href="<?= e(url('products')) ?>" class="btn">Back to list</a>
        </div>
    </div>
</div>
