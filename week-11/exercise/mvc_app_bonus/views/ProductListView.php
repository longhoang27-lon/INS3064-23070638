<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise C - ProductListView (returns product cards as HTML)
 */

require_once __DIR__ . '/BaseView.php';

class ProductListView extends BaseView
{
    public function render(array $data): string
    {
        $cards = '';
        foreach ($data['products'] as $p) {
            $name   = $this->escape($p['name']);
            $price  = $this->escape(number_format((float) $p['price'], 2));
            $stock  = $this->escape((string) $p['stock']);
            $id     = $this->escape((string) $p['id']);
            $cards .= <<<HTML
        <div class="card">
            <h2>{$name}</h2>
            <span class="price">\${$price}</span> | Stock: {$stock}<br>
            <a class="btn" href="index.php?action=detail&amp;id={$id}">View Details</a>
        </div>

HTML;
        }

        return $this->renderLayout('Products', "<h1>Products</h1>\n<div class=\"grid\">\n{$cards}</div>");
    }
}
