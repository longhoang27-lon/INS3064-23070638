-- Name:       Pham Hoang Long
-- Student ID: 23070638
-- Date:       2026-12-16
-- Task:       Week 11 - Exercise 11 - database used by Exercises A, B and C
--             Run this file once in phpMyAdmin before opening the PHP pages.

DROP DATABASE IF EXISTS mvc_store;
CREATE DATABASE mvc_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mvc_store;

CREATE TABLE products (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    price      DECIMAL(10,2) NOT NULL,
    stock      INT           NOT NULL DEFAULT 0,
    created_at DATETIME      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO products (name, price, stock) VALUES
('PHP Handbook',        29.99, 100),
('MySQL Guide',         34.50,  75),
('jQuery Quick Ref',    19.99, 200),
('Web Security Basics', 42.00,  30);
