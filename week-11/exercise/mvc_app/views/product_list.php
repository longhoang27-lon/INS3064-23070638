<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise B - product list view (receives $products)
 */
?>
<h1>Products</h1>
<div class="grid">
    <?php foreach ($products as $p): ?>
        <div class="card">
            <h2><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></h2>
            <span class="price">$<?= number_format((float) $p['price'], 2) ?></span>
            | Stock: <?= (int) $p['stock'] ?>
            <br>
            <a class="btn" href="index.php?action=detail&amp;id=<?= (int) $p['id'] ?>">View Details</a>
        </div>
    <?php endforeach; ?>
</div>
