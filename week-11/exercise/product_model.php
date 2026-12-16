<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise A - ProductModel
 *             Extends Model and adds validation before create() and update().
 */

require_once __DIR__ . '/model.php';

class ProductModel extends Model
{
    // Only these columns may be written (array keys become SQL column names)
    private const COLUMNS = ['name', 'price', 'stock'];

    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->table = 'products';
    }

    // Returns a list of error strings; an empty array means the data is valid
    public function validate(array $data): array
    {
        $errors = [];

        if (trim((string) ($data['name'] ?? '')) === '') {
            $errors[] = 'Product name cannot be empty';
        }

        $price = $data['price'] ?? null;
        if (!is_numeric($price) || (float) $price <= 0) {
            $errors[] = 'Price must be a positive number';
        }

        $stock = $data['stock'] ?? null;
        if (filter_var($stock, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
            $errors[] = 'Stock must be a non-negative integer';
        }

        return $errors;
    }

    public function create(array $data): int
    {
        $data   = $this->onlyColumns($data);
        $errors = $this->validate($data);
        if ($errors) {
            throw new InvalidArgumentException(implode("\n", $errors));
        }

        $data['name'] = trim($data['name']);
        return parent::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $data   = $this->onlyColumns($data);
        $errors = $this->validate($data);
        if ($errors) {
            throw new InvalidArgumentException(implode("\n", $errors));
        }

        $data['name'] = trim($data['name']);
        return parent::update($id, $data);
    }

    // Drop unknown keys so a user can never inject a column name into the SQL
    private function onlyColumns(array $data): array
    {
        return array_intersect_key($data, array_flip(self::COLUMNS));
    }
}
