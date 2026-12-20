<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: Product Management - product list
 *             Homework 15: jQuery (public/js/app.js) loads the rows from the JSON API,
 *             live search (300 ms debounce), category filter, add in a modal,
 *             delete with fade-out. Without JavaScript the server-rendered rows,
 *             the Search button and the pagination still work (progressive enhancement).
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
    <p class="total" id="result-count"><?= (int) $total ?> product(s) found · page <?= (int) $page ?> of <?= (int) $pages ?></p>
    <a href="<?= e(url('products/create')) ?>" class="btn" id="add-product-btn">+ Add Product</a>
</div>

<form method="get" action="index.php" class="search-form" id="filter-form">
    <input type="hidden" name="route" value="products">
    <input type="search" name="q" id="search-input" placeholder="Search by product name" value="<?= e($search) ?>" autocomplete="off">
    <select name="category" id="category-filter">
        <option value="">All categories</option>
        <?php foreach ($categories as $id => $name): ?>
            <option value="<?= (int) $id ?>" <?= $categoryId === (int) $id ? 'selected' : '' ?>><?= e($name) ?></option>
        <?php endforeach; ?>
    </select>
    <!-- Only needed without JavaScript; app.js hides it -->
    <button type="submit" class="btn js-hide">Search</button>
    <span id="loading" class="spinner" role="status" aria-live="polite" hidden><span class="sr-only">Loading…</span></span>
</form>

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
        <tbody id="product-rows">
            <?php foreach ($products as $product): ?>
                <?php require __DIR__ . '/_product_row.php'; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<p class="empty" id="no-results" <?= empty($products) ? '' : 'hidden' ?>>No products match your search.</p>

<?php if ($pages > 1): ?>
    <nav class="pagination js-hide" aria-label="Product pages">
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

<!-- Add-product modal (opened by app.js; without JS the button goes to the normal form) -->
<div class="modal" id="product-modal" hidden>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modal-head">
            <h2 id="modal-title">Add Product</h2>
            <button type="button" class="modal-close js-close-modal" aria-label="Close">&times;</button>
        </div>
        <form id="product-form" enctype="multipart/form-data" novalidate>
            <div class="form-error" id="form-error" hidden></div>
            <label for="m-name">Name *</label>
            <input type="text" id="m-name" name="name" maxlength="200" required>
            <small class="field-error" data-for="name"></small>

            <label for="m-price">Price (USD) *</label>
            <input type="number" id="m-price" name="price" step="0.01" min="0.01" required>
            <small class="field-error" data-for="price"></small>

            <label for="m-category">Category *</label>
            <select id="m-category" name="category_id" required>
                <option value="">— Choose a category —</option>
                <?php foreach ($categories as $id => $name): ?>
                    <option value="<?= (int) $id ?>"><?= e($name) ?></option>
                <?php endforeach; ?>
            </select>
            <small class="field-error" data-for="category_id"></small>

            <label for="m-description">Description</label>
            <textarea id="m-description" name="description" rows="3" maxlength="2000"></textarea>
            <small class="field-error" data-for="description"></small>

            <label for="m-image">Image <span class="muted">(JPG, PNG or GIF, max 2 MB)</span></label>
            <input type="file" id="m-image" name="image" accept="image/jpeg,image/png,image/gif">
            <small class="field-error" data-for="image"></small>

            <div class="form-actions">
                <button type="submit" class="btn" id="save-product">Save product</button>
                <button type="button" class="btn btn-grey js-close-modal">Cancel</button>
            </div>
        </form>
    </div>
</div>
