<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise B - product detail view (receives $product or null)
 */
?>
<?php if ($product === null): ?>
    <div class="notice">
        <h1>Product not found</h1>
        <p>There is no product with that id.</p>
    </div>
<?php else: ?>
    <div class="card">
        <h1><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Price: <span class="price">$<?= number_format((float) $product['price'], 2) ?></span></p>
        <p>Stock: <?= (int) $product['stock'] ?></p>
    </div>
<?php endif; ?>
<a class="btn" href="index.php?action=list">&larr; Back to list</a>
