<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-15
 * Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - base Model
 *             Abstract: it cannot be created on its own, only extended.
 *             Every model gets the shared PDO connection in $db.
 */

namespace App\Models;

use App\Core\Database;
use PDO;

abstract class Model
{
    // protected: visible in child classes (ContactModel), hidden from outside
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
}
