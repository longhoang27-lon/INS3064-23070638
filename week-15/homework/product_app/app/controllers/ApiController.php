<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: AJAX Product Management - ApiController
 *             JSON endpoints used by jQuery (public/js/app.js):
 *               GET    index.php?route=api/products&search=&category_id=  list
 *               POST   index.php?route=api/products                       create (FormData, image)
 *               DELETE index.php?route=api/products&id=N                  delete
 *               GET    index.php?route=api/categories                     categories
 *             Every answer: {"success": bool, "data"|"errors": ..., "message": "..."}
 *             The Router already checked the login and the CSRF token.
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Core\ImageUpload;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use Throwable;

class ApiController extends Controller
{
    private ProductModel $products;
    private CategoryModel $categories;

    public function __construct()
    {
        $this->products   = new ProductModel();
        $this->categories = new CategoryModel();
    }

    // api/products: one URL, the HTTP method chooses the action (REST style)
    public function products(): void
    {
        try {
            match ($_SERVER['REQUEST_METHOD']) {
                'GET'    => $this->listProducts(),
                'POST'   => $this->createProduct(),
                'DELETE' => $this->deleteProduct(),
                default  => $this->json(405, ['success' => false, 'message' => 'Method not allowed.']),
            };
        } catch (Throwable $e) {
            $this->serverError($e);
        }
    }

    // GET api/categories
    public function categories(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->json(405, ['success' => false, 'message' => 'Method not allowed.']);
        }
        try {
            $data = [];
            foreach ($this->categories->options() as $id => $name) {
                $data[] = ['id' => (int) $id, 'name' => $name];
            }
            $this->json(200, ['success' => true, 'data' => $data, 'message' => count($data) . ' categories']);
        } catch (Throwable $e) {
            $this->serverError($e);
        }
    }

    // ---------- actions ----------

    private function listProducts(): void
    {
        $search     = trim((string) ($_GET['search'] ?? ''));
        $categoryId = filter_var($_GET['category_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $categoryId = $categoryId === false ? null : $categoryId;

        $rows = $this->products->search($search, $categoryId);
        $this->json(200, [
            'success' => true,
            'data'    => array_map([$this, 'present'], $rows),
            'message' => count($rows) . ' product(s) found',
        ]);
    }

    private function createProduct(): void
    {
        // A file bigger than post_max_size empties $_POST and $_FILES
        if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            $this->json(400, ['success' => false, 'errors' => ['image' => 'The file is far too large (max 2 MB).'], 'message' => 'Validation failed']);
        }

        // Same validation as the normal form (ProductModel::validate + ImageUpload::validate)
        [$product, $errors] = $this->products->validate($_POST, $this->categories->options());
        if (ImageUpload::hasFile('image')) {
            $imageError = ImageUpload::validate($_FILES['image']);
            if ($imageError !== null) {
                $errors['image'] = $imageError;
            }
        }

        if ($errors) {
            $this->json(400, ['success' => false, 'errors' => $errors, 'message' => 'Validation failed']);
        }

        $product['image'] = ImageUpload::hasFile('image') ? ImageUpload::save($_FILES['image']) : null;
        $id = $this->products->create($product);

        $this->json(201, [
            'success' => true,
            'data'    => $this->present($this->products->find($id)),
            'message' => 'Product "' . $product['name'] . '" created successfully.',
        ]);
    }

    private function deleteProduct(): void
    {
        $id      = $this->idFrom($_GET);
        $product = $id !== null ? $this->products->find($id) : null;
        if ($product === null) {
            $this->json(404, ['success' => false, 'message' => 'Product not found. It may already be deleted.']);
        }

        $this->products->delete($id);
        ImageUpload::delete($product['image']); // no orphan files in uploads/

        $this->json(200, [
            'success' => true,
            'data'    => ['id' => $id],
            'message' => 'Product "' . $product['name'] . '" deleted successfully.',
        ]);
    }

    // ---------- helpers ----------

    /**
     * Only the fields the page needs. Values are raw text: jQuery puts them
     * in the page with .text() / .attr(), which escapes them (no XSS).
     */
    private function present(array $row): array
    {
        return [
            'id'            => (int) $row['id'],
            'name'          => $row['name'],
            'price'         => (float) $row['price'],
            'price_label'   => money($row['price']),
            'category_id'   => $row['category_id'] === null ? null : (int) $row['category_id'],
            'category_name' => $row['category_name'],
            'image_url'     => image_url($row['image']),
            'updated_at'    => date('d M Y, H:i', strtotime($row['updated_at'])),
            'show_url'      => url('products/show', ['id' => $row['id']]),
            'edit_url'      => url('products/edit', ['id' => $row['id']]),
            'delete_url'    => url('products/delete', ['id' => $row['id']]),
        ];
    }

    private function serverError(Throwable $e): never
    {
        error_log('API error: ' . $e->getMessage()); // details only in the log
        $this->json(500, ['success' => false, 'message' => 'Something went wrong on the server. Please try again.']);
    }

    private function json(int $status, array $payload): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
