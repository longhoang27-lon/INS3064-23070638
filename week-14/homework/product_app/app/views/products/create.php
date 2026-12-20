<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Product Management - add product form
 */
?>
<div class="card">
    <h1>Add Product</h1>
    <?php if ($errors): ?><div class="flash flash-error">Please fix the errors below.</div><?php endif; ?>

    <form method="post" action="<?= e(url('products/store')) ?>" enctype="multipart/form-data" novalidate>
        <?= \App\Core\Csrf::field() ?>
        <?php require __DIR__ . '/_form.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn">Save product</button>
            <a href="<?= e(url('products')) ?>" class="btn btn-grey">Cancel</a>
        </div>
    </form>
</div>
