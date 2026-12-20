-- Name:       Pham Hoang Long
-- Student ID: 23070638
-- Date:       2026-12-20
-- Task:       Week 12 - Exercise 12 - database for product_manager
--             Run once in phpMyAdmin; config.php then creates/seeds the tables if missing.

DROP DATABASE IF EXISTS product_manager;
CREATE DATABASE product_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE product_manager;

CREATE TABLE categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name        VARCHAR(100) NOT NULL,
    price       DECIMAL(10,2) NOT NULL,
    stock       INT DEFAULT 0,
    description TEXT,
    image       VARCHAR(255) DEFAULT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories (id, name) VALUES
(1, 'Books'), (2, 'Electronics'), (3, 'Clothing'), (4, 'Accessories');

INSERT INTO products (category_id, name, price, stock, description) VALUES
(1, 'PHP Handbook',      29.99, 100, 'A comprehensive guide to PHP 8'),
(1, 'MySQL Guide',       34.50,   8, 'Learn MySQL from scratch'),
(2, 'Wireless Mouse',    22.00, 200, 'Ergonomic wireless mouse'),
(2, 'USB-C Hub',         45.99,   5, '7-in-1 USB-C hub'),
(3, 'Developer T-Shirt', 19.99, 150, '100% cotton, says "It works on my machine"');
