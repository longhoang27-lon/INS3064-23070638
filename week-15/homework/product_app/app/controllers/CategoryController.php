<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: Product Management - CategoryController
 *             Full CRUD for categories. Delete explains that the products are
 *             kept and become "Uncategorized" (FK ON DELETE SET NULL).
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CategoryModel;

class CategoryController extends Controller
{
    private CategoryModel $model;

    public function __construct()
    {
        $this->model = new CategoryModel();
    }

    // GET categories
    public function index(): void
    {
        $this->render('categories/index', [
            'pageTitle'  => 'Categories',
            'categories' => $this->model->allWithCounts(),
        ]);
    }

    // GET categories/create
    public function create(): void
    {
        $this->render('categories/create', [
            'pageTitle' => 'Add Category',
            'category'  => ['name' => '', 'description' => ''],
            'errors'    => [],
        ]);
    }

    // POST categories/store
    public function store(): void
    {
        $this->requirePost('categories');

        [$category, $errors] = $this->model->validate($_POST);
        if ($errors) {
            $this->render('categories/create', [
                'pageTitle' => 'Add Category',
                'category'  => $category,
                'errors'    => $errors,
            ]);
            return;
        }

        $this->model->create($category);
        $this->redirect('categories', 'Category "' . $category['name'] . '" created successfully.');
    }

    // GET categories/edit&id=
    public function edit(): void
    {
        $category = $this->findOr404($this->idFrom($_GET));
        if ($category === null) {
            return;
        }

        $this->render('categories/edit', [
            'pageTitle' => 'Edit Category',
            'category'  => $category,
            'errors'    => [],
        ]);
    }

    // POST categories/update
    public function update(): void
    {
        $this->requirePost('categories');

        $id = $this->idFrom($_POST);
        if ($this->findOr404($id) === null) {
            return;
        }

        [$category, $errors] = $this->model->validate($_POST, $id);
        if ($errors) {
            $this->render('categories/edit', [
                'pageTitle' => 'Edit Category',
                'category'  => $category + ['id' => $id],
                'errors'    => $errors,
            ]);
            return;
        }

        $this->model->update($id, $category);
        $this->redirect('categories', 'Category "' . $category['name'] . '" updated successfully.');
    }

    // GET categories/delete&id= : confirmation page;  POST: really delete
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id       = $this->idFrom($_POST);
            $category = $id !== null ? $this->model->find($id) : null;
            if ($category === null) {
                $this->redirect('categories', 'That category was already deleted.', 'warning');
            }

            $affected = $this->model->productCount($id);
            $this->model->delete($id);

            $message = 'Category "' . $category['name'] . '" deleted successfully.';
            if ($affected > 0) {
                $message .= " Its $affected product(s) are kept as Uncategorized.";
            }
            $this->redirect('categories', $message);
        }

        $category = $this->findOr404($this->idFrom($_GET));
        if ($category === null) {
            return;
        }

        $this->render('categories/delete', [
            'pageTitle'    => 'Delete Category',
            'category'     => $category,
            'productCount' => $this->model->productCount((int) $category['id']),
        ]);
    }

    private function findOr404(?int $id): ?array
    {
        $category = $id !== null ? $this->model->find($id) : null;
        if ($category === null) {
            $this->notFound('Category not found.');
        }
        return $category;
    }
}
