<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: Product Management - ProductController
 *             List (search + category filter + pagination), detail, create,
 *             edit (optional image replacement) and delete with confirmation.
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Core\ImageUpload;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductController extends Controller
{
    private ProductModel $model;
    private CategoryModel $categories;

    public function __construct()
    {
        $this->model      = new ProductModel();
        $this->categories = new CategoryModel();
    }

    // GET products  (?q=&category=&page=)
    public function index(): void
    {
        $search     = trim((string) ($_GET['q'] ?? ''));
        $categoryId = filter_var($_GET['category'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $categoryId = $categoryId === false ? null : $categoryId;
        $page       = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;

        $result = $this->model->paginate($search, $categoryId, $page);

        $this->render('products/index', [
            'pageTitle'  => 'Products',
            'products'   => $result['items'],
            'total'      => $result['total'],
            'page'       => $result['page'],
            'pages'      => $result['pages'],
            'search'     => $search,
            'categoryId' => $categoryId,
            'categories' => $this->categories->options(),
        ]);
    }

    // GET products/show&id=
    public function show(): void
    {
        $product = $this->findOr404($this->idFrom($_GET));
        if ($product === null) {
            return;
        }
        $this->render('products/show', ['pageTitle' => $product['name'], 'product' => $product]);
    }

    // GET products/create
    public function create(): void
    {
        $this->showForm('products/create', 'Add Product', [
            'name' => '', 'description' => '', 'price' => '', 'category_id' => '', 'image' => null,
        ]);
    }

    // POST products/store
    public function store(): void
    {
        $this->requirePost('products');

        $options = $this->categories->options();
        [$product, $errors] = $this->model->validate($_POST, $options);
        $errors += $this->checkImage();
        $product['image'] = null;

        if ($errors) {
            $this->showForm('products/create', 'Add Product', $product, $errors);
            return;
        }

        if (ImageUpload::hasFile('image')) {
            $product['image'] = ImageUpload::save($_FILES['image']);
        }

        $this->model->create($product);
        $this->redirect('products', 'Product "' . $product['name'] . '" created successfully.');
    }

    // GET products/edit&id=
    public function edit(): void
    {
        $product = $this->findOr404($this->idFrom($_GET));
        if ($product === null) {
            return;
        }
        $this->showForm('products/edit', 'Edit Product', array_map(fn($v) => $v ?? '', $product));
    }

    // POST products/update
    public function update(): void
    {
        $this->requirePost('products');

        $id       = $this->idFrom($_POST);
        $existing = $this->findOr404($id);
        if ($existing === null) {
            return;
        }

        [$product, $errors] = $this->model->validate($_POST, $this->categories->options());
        $errors += $this->checkImage();
        $product['id']    = $id;
        $product['image'] = $existing['image']; // keep the old image unless a new one is uploaded

        if ($errors) {
            $this->showForm('products/edit', 'Edit Product', $product, $errors);
            return;
        }

        if (ImageUpload::hasFile('image')) {
            $product['image'] = ImageUpload::save($_FILES['image']);
            ImageUpload::delete($existing['image']); // replace: remove the old file
        }

        $this->model->update($id, $product);
        $this->redirect('products', 'Product "' . $product['name'] . '" updated successfully.');
    }

    // GET products/delete&id= : confirmation page;  POST: really delete
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id      = $this->idFrom($_POST);
            $product = $id !== null ? $this->model->find($id) : null;
            if ($product === null) {
                $this->redirect('products', 'That product was already deleted.', 'warning');
            }

            $this->model->delete($id);
            ImageUpload::delete($product['image']); // no orphan files in uploads/
            $this->redirect('products', 'Product "' . $product['name'] . '" deleted successfully.');
        }

        $product = $this->findOr404($this->idFrom($_GET));
        if ($product === null) {
            return;
        }
        $this->render('products/delete', ['pageTitle' => 'Delete Product', 'product' => $product]);
    }

    // ---------- private helpers ----------

    private function showForm(string $view, string $title, array $product, array $errors = []): void
    {
        $this->render($view, [
            'pageTitle'  => $title,
            'product'    => $product,
            'errors'     => $errors,
            'categories' => $this->categories->options(),
        ]);
    }

    /**
     * ['image' => message] when the chosen file is not acceptable, [] otherwise.
     * A form bigger than PHP's post_max_size arrives with an empty $_POST.
     */
    private function checkImage(): array
    {
        if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            return ['image' => 'The file is far too large (max 2 MB).'];
        }
        if (!ImageUpload::hasFile('image')) {
            return [];
        }
        $error = ImageUpload::validate($_FILES['image']);
        return $error === null ? [] : ['image' => $error . ' Please choose the image again.'];
    }

    private function findOr404(?int $id): ?array
    {
        $product = $id !== null ? $this->model->find($id) : null;
        if ($product === null) {
            $this->notFound('Product not found.');
        }
        return $product;
    }
}
