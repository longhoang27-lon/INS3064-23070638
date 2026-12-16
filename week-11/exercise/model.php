<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise A - base Model class
 *             Holds the PDO connection and generic CRUD methods.
 *             Child classes only need to set $table.
 */

class Model
{
    protected PDO $pdo;
    protected string $table;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // SELECT * FROM table
    public function findAll(): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM `{$this->table}` ORDER BY id");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // One row by primary key, or false if it does not exist
    public function findById(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM `{$this->table}` WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // INSERT built from the array keys: ['name' => 'Mouse'] -> (name) VALUES (:name)
    public function create(array $data): int
    {
        $columns      = array_keys($data);
        $placeholders = array_map(fn($col) => ':' . $col, $columns);

        $sql = sprintf(
            'INSERT INTO `%s` (%s) VALUES (%s)',
            $this->table,
            implode(', ', array_map(fn($col) => "`$col`", $columns)),
            implode(', ', $placeholders)
        );

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array_combine($placeholders, array_values($data)));

        return (int) $this->pdo->lastInsertId();
    }

    // UPDATE built from the array keys: ['price' => 5] -> SET price = :price
    public function update(int $id, array $data): bool
    {
        $sets   = [];
        $params = [':id' => $id];
        foreach ($data as $col => $value) {
            $sets[]             = "`$col` = :$col";
            $params[':' . $col] = $value;
        }

        $sql  = sprintf('UPDATE `%s` SET %s WHERE id = :id', $this->table, implode(', ', $sets));
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM `{$this->table}` WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
