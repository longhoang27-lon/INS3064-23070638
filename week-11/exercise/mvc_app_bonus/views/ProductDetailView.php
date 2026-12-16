<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise C - ProductDetailView (handles a null product)
 */

require_once __DIR__ . '/BaseView.php';

class ProductDetailView extends BaseView
{
    public function render(array $data): string
    {
        $product = $data['product'] ?? null;
        $back    = '<a class="btn" href="index.php?action=list">&larr; Back to list</a>';

        if ($product === null) {
            return $this->renderLayout(
                'Product not found',
                "<div class=\"error\"><h1>Product not found</h1><p>There is no product with that id.</p></div>\n{$back}"
            );
        }

        $name  = $this->escape($product['name']);
        $price = $this->escape(number_format((float) $product['price'], 2));
        $stock = $this->escape((string) $product['stock']);

        $content = <<<HTML
<div class="card">
    <h1>{$name}</h1>
    <p>Price: <span class="price">\${$price}</span></p>
    <p>Stock: {$stock}</p>
</div>
{$back}
HTML;

        return $this->renderLayout($product['name'], $content);
    }
}
