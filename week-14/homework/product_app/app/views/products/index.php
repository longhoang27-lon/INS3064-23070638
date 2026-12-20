<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Homework 14: Product Management - product list
 *             Search by name + category filter (values kept in the form),
 *             10 products per page, page links keep the search and filter.
 */
?>
<?php
// Every page link keeps the current search and category filter
$pageLink = fn(int $n): string => url('products', array_filter([
    'q'        => $search,
    'category' => $categoryId,
    'page'     => $n,
], fn($v) => $v !== '' && $v !== null));
?>
<div class="page-head">
    <h1>Products</h1>
    <p class="total"><?= (int) $total ?> product(s) found · page <?= (int) $page ?> of <?= (int) $pages ?></p>
</div>

<form method="get" action="index.php" class="search-form">
    <input type="hidden" name="route" value="products">
    <input type="search" name="q" placeholder="Search by product name" value="<?= e($search) ?>">
    <select name="category">
        <option value="">All categories</option>
        <?php foreach ($categories as $id => $name): ?>
            <option value="<?= (int) $id ?>" <?= $categoryId === (int) $id ? 'selected' : '' ?>><?= e($name) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn">Search</button>
    <?php if ($search !== '' || $categoryId !== null): ?>
        <a href="<?= e(url('products')) ?>" class="btn btn-grey">Clear</a>
    <?php endif; ?>
</form>

<?php if (empty($products)): ?>
    <p class="empty">No products match your search. <a href="<?= e(url('products/create')) ?>">Add a product</a></p>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table products">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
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
                            <a href="<?= e(url('products/delete', ['id' => $product['id']])) ?>" class="btn btn-small btn-red">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pages > 1): ?>
        <nav class="pagination" aria-label="Product pages">
            <?php if ($page > 1): ?>
                <a href="<?= e($pageLink($page - 1)) ?>">&laquo; Previous</a>
            <?php else: ?>
                <span class="disabled">&laquo; Previous</span>
            <?php endif; ?>

            <?php for ($n = 1; $n <= $pages; $n++): ?>
                <?php if ($n === $page): ?>
                    <span class="current" aria-current="page"><?= $n ?></span>
                <?php else: ?>
                    <a href="<?= e($pageLink($n)) ?>"><?= $n ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $pages): ?>
                <a href="<?= e($pageLink($page + 1)) ?>">Next &raquo;</a>
            <?php else: ?>
                <span class="disabled">Next &raquo;</span>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>
