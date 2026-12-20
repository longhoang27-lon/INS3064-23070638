<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Product Management - edit category form
 */
?>
<div class="card">
    <h1>Edit Category</h1>
    <?php if ($errors): ?><div class="flash flash-error">Please fix the errors below.</div><?php endif; ?>

    <form method="post" action="<?= e(url('categories/update')) ?>" novalidate>
        <?= \App\Core\Csrf::field() ?>
        <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
        <?php require __DIR__ . '/_form.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn">Update category</button>
            <a href="<?= e(url('categories')) ?>" class="btn btn-grey">Cancel</a>
        </div>
    </form>
</div>
