<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: Product Management - ProductModel
 *             All SQL for products: search + category filter + pagination,
 *             find, create, update, delete, validation. Prepared statements only.
 */

namespace App\Models;

use PDO;

class ProductModel extends Model
{
    public const PER_PAGE = 10;

    /**
     * Build the WHERE part shared by the list and the count query.
     * Values are never put into the SQL string, only placeholders.
     */
    private function filters(string $search, ?int $categoryId): array
    {
        $where  = [];
        $params = [];

        if ($search !== '') {
            $where[]           = 'p.name LIKE :search';
            $params[':search'] = '%' . $search . '%'; // partial match
        }
        if ($categoryId !== null) {
            $where[]             = 'p.category_id = :category';
            $params[':category'] = $categoryId;
        }

        // $where only contains the fixed strings above; user input goes ONLY into $params
        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }

    /**
     * One page of products plus everything the pagination needs.
     */
    public function paginate(string $search, ?int $categoryId, int $page): array
    {
        [$where, $params] = $this->filters($search, $categoryId);

        // 1. How many products match? -> how many pages
        $count = $this->db->prepare("SELECT COUNT(*) FROM products p $where");
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page  = min(max(1, $page), $pages); // keep the page inside 1..$pages

        // 2. Only the rows of this page (LIMIT / OFFSET bound as integers)
        $stmt = $this->db->prepare(
            "SELECT p.id, p.name, p.price, p.image, p.updated_at, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             $where
             ORDER BY p.created_at DESC, p.id DESC
             LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', self::PER_PAGE, PDO::PARAM_INT);
        $stmt->bindValue(':offset', ($page - 1) * self::PER_PAGE, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'page'  => $page,
            'pages' => $pages,
        ];
    }

    /**
     * Homework 15 API: every matching product (no pages), newest first.
     * $limit keeps the JSON small even with many products.
     */
    public function search(string $search, ?int $categoryId, int $limit = 100): array
    {
        [$where, $params] = $this->filters($search, $categoryId);

        $stmt = $this->db->prepare(
            "SELECT p.id, p.name, p.price, p.image, p.category_id, p.updated_at, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             $where
             ORDER BY p.created_at DESC, p.id DESC
             LIMIT :limit"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (name, description, price, category_id, image)
             VALUES (:name, :description, :price, :category_id, :image)'
        );
        $stmt->execute($this->toParams($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            'UPDATE products
             SET name = :name, description = :description, price = :price,
                 category_id = :category_id, image = :image
             WHERE id = :id'
        );
        $stmt->execute($this->toParams($data) + [':id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Returns [clean data, errors]. $categoryOptions = id => name from CategoryModel.
     */
    public function validate(array $input, array $categoryOptions): array
    {
        $data = [
            'name'        => trim((string) ($input['name'] ?? '')),
            'description' => trim((string) ($input['description'] ?? '')),
            'price'       => trim((string) ($input['price'] ?? '')),
            'category_id' => trim((string) ($input['category_id'] ?? '')),
        ];
        $errors = [];

        if ($data['name'] === '') {
            $errors['name'] = 'Product name is required.';
        } elseif (mb_strlen($data['name']) > 200) {
            $errors['name'] = 'Product name must be at most 200 characters.';
        }

        if ($data['price'] === '') {
            $errors['price'] = 'Price is required.';
        } elseif (!is_numeric($data['price']) || (float) $data['price'] <= 0) {
            $errors['price'] = 'Price must be a number greater than 0.';
        } elseif ((float) $data['price'] > 99999999.99) {
            $errors['price'] = 'Price is too large.';
        }

        // The category must be one of the existing categories (the dropdown can be edited in DevTools)
        $categoryId = filter_var($data['category_id'], FILTER_VALIDATE_INT);
        if ($categoryId === false || !isset($categoryOptions[$categoryId])) {
            $errors['category_id'] = 'Please choose a category from the list.';
        }

        if (mb_strlen($data['description']) > 2000) {
            $errors['description'] = 'Description must be at most 2000 characters.';
        }

        return [$data, $errors];
    }

    private function toParams(array $data): array
    {
        return [
            ':name'        => $data['name'],
            ':description' => $data['description'] === '' ? null : $data['description'],
            ':price'       => $data['price'],
            ':category_id' => (int) $data['category_id'],
            ':image'       => $data['image'] ?? null,
        ];
    }
}
