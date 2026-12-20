<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: Product Management - category list (receives $categories with product_count)
 */
?>
<div class="page-head">
    <h1>Categories</h1>
    <a href="<?= e(url('categories/create')) ?>" class="btn">+ Add Category</a>
</div>

<?php if (empty($categories)): ?>
    <p class="empty">No categories yet.</p>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Products</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td data-label="Name"><strong><?= e($category['name']) ?></strong></td>
                        <td data-label="Description"><?= e($category['description'] ?? '—') ?></td>
                        <td data-label="Products">
                            <a href="<?= e(url('products', ['category' => $category['id']])) ?>"><?= (int) $category['product_count'] ?></a>
                        </td>
                        <td data-label="Created"><?= e(date('d M Y', strtotime($category['created_at']))) ?></td>
                        <td data-label="Actions" class="actions">
                            <a href="<?= e(url('categories/edit', ['id' => $category['id']])) ?>" class="btn btn-small btn-grey">Edit</a>
                            <a href="<?= e(url('categories/delete', ['id' => $category['id']])) ?>" class="btn btn-small btn-red">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
