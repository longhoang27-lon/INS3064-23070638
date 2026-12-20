<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: Product Management - CategoryModel
 *             All SQL for the categories table (prepared statements only).
 */

namespace App\Models;

class CategoryModel extends Model
{
    /**
     * All categories with how many products each one has (for the list page).
     */
    public function allWithCounts(): array
    {
        $stmt = $this->db->prepare(
            'SELECT c.id, c.name, c.description, c.created_at, COUNT(p.id) AS product_count
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id
             GROUP BY c.id, c.name, c.description, c.created_at
             ORDER BY c.name'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * id => name, used for the dropdowns.
     */
    public function options(): array
    {
        $stmt = $this->db->prepare('SELECT id, name FROM categories ORDER BY name');
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_KEY_PAIR);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, description, created_at FROM categories WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function exists(int $id): bool
    {
        return $this->find($id) !== null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO categories (name, description) VALUES (:name, :description)');
        $stmt->execute([':name' => $data['name'], ':description' => $data['description']]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare('UPDATE categories SET name = :name, description = :description WHERE id = :id');
        $stmt->execute([':name' => $data['name'], ':description' => $data['description'], ':id' => $id]);
    }

    /**
     * The foreign key is ON DELETE SET NULL, so MySQL itself sets
     * products.category_id to NULL for the products of this category.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function productCount(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM products WHERE category_id = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function nameExists(string $name, ?int $ignoreId = null): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM categories WHERE name = :name AND id <> :id');
        $stmt->execute([':name' => $name, ':id' => $ignoreId ?? 0]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Returns [clean data, errors]. Errors are keyed by field name.
     */
    public function validate(array $input, ?int $ignoreId = null): array
    {
        $data = [
            'name'        => trim((string) ($input['name'] ?? '')),
            'description' => trim((string) ($input['description'] ?? '')),
        ];
        $errors = [];

        if ($data['name'] === '') {
            $errors['name'] = 'Category name is required.';
        } elseif (mb_strlen($data['name']) > 100) {
            $errors['name'] = 'Category name must be at most 100 characters.';
        } elseif ($this->nameExists($data['name'], $ignoreId)) {
            $errors['name'] = 'A category with this name already exists.';
        }

        if (mb_strlen($data['description']) > 1000) {
            $errors['description'] = 'Description must be at most 1000 characters.';
        }

        $data['description'] = $data['description'] === '' ? null : $data['description'];
        return [$data, $errors];
    }
}
