<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise C - Product model (same as Exercise B) (data only, no HTML)
 */

class Product
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->prepare('SELECT id, name, price, stock FROM products ORDER BY id');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // One product, or null when the id does not exist
    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, name, price, stock FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }
}
