<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise B - ProductController
 *             Gets data from the model and chooses a view. No HTML here.
 */

class ProductController
{
    private Product $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new Product($pdo);
    }

    // index.php?action=list
    public function list(): void
    {
        $products  = $this->model->getAll();
        $pageTitle = 'Products';
        $view      = __DIR__ . '/../views/product_list.php';
        require __DIR__ . '/../views/layout.php';
    }

    // index.php?action=detail&id=X
    public function detail(int $id): void
    {
        $product = $this->model->getById($id);
        if ($product === null) {
            http_response_code(404);
        }
        $pageTitle = $product['name'] ?? 'Product not found';
        $view      = __DIR__ . '/../views/product_detail.php';
        require __DIR__ . '/../views/layout.php';
    }

    // Unknown action
    public function notFound(): void
    {
        http_response_code(404);
        $pageTitle = '404 — Page not found';
        $view      = null; // layout prints the 404 message when there is no view
        require __DIR__ . '/../views/layout.php';
    }
}
