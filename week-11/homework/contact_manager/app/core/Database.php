<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-15
 * Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - Database
 *             Singleton: only ONE PDO connection is created per request.
 */

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    // The single shared instance (null until the first call)
    private static ?Database $instance = null;

    private PDO $connection;

    // private: nobody can write "new Database()" from outside
    private function __construct()
    {
        $config = require __DIR__ . '/../../config/database.php';

        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";

        try {
            $this->connection = new PDO($dsn, $config['user'], $config['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // SQL errors become exceptions
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // rows as ['column' => value]
                PDO::ATTR_EMULATE_PREPARES   => false,                  // real prepared statements
            ]);
        } catch (PDOException $e) {
            // Log the technical message, show a friendly one
            error_log('contact_manager connection failed: ' . $e->getMessage());
            http_response_code(500);
            exit('Could not connect to the database. Please start MySQL in XAMPP and import setup.sql.');
        }
    }

    // A singleton must not be copied
    private function __clone()
    {
    }

    /**
     * Return the one shared Database object, creating it on the first call.
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
