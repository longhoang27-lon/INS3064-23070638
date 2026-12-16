<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise C - ProductController using view objects
 *             Instead of include, it creates a view object and echoes render().
 */

class ProductController
{
    private Product $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new Product($pdo);
    }

    public function list(): void
    {
        $products = $this->model->getAll();
        $view     = new ProductListView();
        echo $view->render(['products' => $products]);
    }

    public function detail(int $id): void
    {
        $product = $this->model->getById($id);
        if ($product === null) {
            http_response_code(404);
        }
        $view = new ProductDetailView();
        echo $view->render(['product' => $product]);
    }

    public function notFound(): void
    {
        http_response_code(404);
        $view = new ErrorView();
        echo $view->render(['code' => 404, 'message' => 'Page not found']);
    }
}
