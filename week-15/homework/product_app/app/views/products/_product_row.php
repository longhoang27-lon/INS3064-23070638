<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: AJAX Product Management - one product row (partial)
 *             Used by the no-JavaScript fallback. app.js builds the SAME markup
 *             from the JSON API (function buildRow), so both look identical.
 *             Needs $product.
 */
?>
<tr data-id="<?= (int) $product['id'] ?>">
    <td data-label="Image">
        <?php if (image_url($product['image'])): ?>
            <img src="<?= e(image_url($product['image'])) ?>" alt="<?= e($product['name']) ?>" class="thumb">
        <?php else: ?>
            <span class="thumb no-image">No image</span>
        <?php endif; ?>
    </td>
    <td data-label="Name">
        <a href="<?= e(url('products/show', ['id' => $product['id']])) ?>"><strong><?= e($product['name']) ?></strong></a>
    </td>
    <td data-label="Category">
        <?php if ($product['category_name'] === null): ?>
            <span class="tag tag-none">Uncategorized</span>
        <?php else: ?>
            <span class="tag"><?= e($product['category_name']) ?></span>
        <?php endif; ?>
    </td>
    <td data-label="Price" class="price"><?= e(money($product['price'])) ?></td>
    <td data-label="Updated"><?= e(date('d M Y, H:i', strtotime($product['updated_at']))) ?></td>
    <td data-label="Actions" class="actions">
        <a href="<?= e(url('products/show', ['id' => $product['id']])) ?>" class="btn btn-small">View</a>
        <a href="<?= e(url('products/edit', ['id' => $product['id']])) ?>" class="btn btn-small btn-grey">Edit</a>
        <a href="<?= e(url('products/delete', ['id' => $product['id']])) ?>" class="btn btn-small btn-red js-delete"
           data-id="<?= (int) $product['id'] ?>" data-name="<?= e($product['name']) ?>">Delete</a>
    </td>
</tr>
