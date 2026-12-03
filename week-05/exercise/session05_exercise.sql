-- =============================================================
-- Name:       Pham Hoang Long
-- Student ID: 23070638
-- Date:       2026-12-03
-- Task:       Week 05 - In-class exercise: Introduction to SQL
--             Exercise A: Basic CRUD (required)
--             Exercise B: Advanced Queries (required)
--             Exercise C: Reporting (bonus)
-- Works on shop_db. The setup block rebuilds shop_db (empty products)
-- so the whole file runs from top to bottom without errors.
-- =============================================================


-- =============================================================
-- Setup: shop_db with 4 categories (same structure as Week 04)
-- =============================================================
DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE categories (
    category_id   INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description   TEXT,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id    INT AUTO_INCREMENT PRIMARY KEY,
    product_name  VARCHAR(200) NOT NULL,
    description   TEXT,
    price         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock_qty     INT NOT NULL DEFAULT 0,
    category_id   INT,
    is_active     TINYINT(1) NOT NULL DEFAULT 1,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (category_name, description) VALUES
    ('Laptops',     'Portable computers'),
    ('Smartphones', 'Mobile phones'),
    ('Accessories', 'Computer accessories'),
    ('Audio',       'Audio equipment');


-- =============================================================
-- Exercise A: Basic CRUD
-- =============================================================

-- ---------- 1. INSERT (Create): 10 products in 4 categories ----------
INSERT INTO products (product_name, description, price, stock_qty, category_id) VALUES
    ('MacBook Air M2',        'Apple laptop M2 chip',          1299.00,  25, 1),
    ('Dell XPS 15',           '15-inch premium laptop',        1499.00,  15, 1),
    ('Lenovo ThinkPad X1',    'Business ultrabook',            1399.00,  20, 1),
    ('iPhone 15',             'Apple smartphone',               999.00,  50, 2),
    ('Samsung Galaxy S24',    'Samsung flagship phone',         849.00,  40, 2),
    ('Xiaomi 14',             'Xiaomi flagship phone',          699.00,  60, 2),
    ('Logitech MX Master 3S', 'Wireless ergonomic mouse',        99.00, 100, 3),
    ('USB-C Hub 7-in-1',      'Multi-port USB-C adapter',        49.00, 200, 3),
    ('AirPods Pro 2',         'Apple earbuds with ANC',         249.00,  60, 4),
    ('Sony WH-1000XM5',       'Noise-cancelling headphones',    349.00,  30, 4);

-- Verify: should show 10 rows
SELECT product_id, product_name, price, stock_qty, category_id FROM products;

-- ---------- 2. SELECT with WHERE (Read) ----------

-- Q1: products priced above 1000 (expected: MacBook Air M2, Dell XPS 15, Lenovo ThinkPad X1)
SELECT product_name, price, stock_qty
FROM products
WHERE price > 1000;

-- Q2: products in category 2 (Smartphones)
SELECT product_name, price
FROM products
WHERE category_id = 2;

-- Q3: products priced between 200 and 1000 (BETWEEN includes both ends)
SELECT product_name, price
FROM products
WHERE price BETWEEN 200 AND 1000;

-- Q4: names containing "Pro" (expected: AirPods Pro 2)
SELECT product_name, price
FROM products
WHERE product_name LIKE '%Pro%';

-- Q5: products in categories 1 or 4 (Laptops or Audio)
SELECT product_name, category_id, price
FROM products
WHERE category_id IN (1, 4);

-- ---------- 3. UPDATE ----------

-- Q6: raise the price of iPhone 15 by 10% (999.00 -> 1098.90)
UPDATE products
SET price = price * 1.10
WHERE product_name = 'iPhone 15';

SELECT product_name, price FROM products WHERE product_name = 'iPhone 15';

-- Q7: products with fewer than 20 units are taken off sale (only Dell XPS 15 has 15)
UPDATE products
SET stock_qty = 0, is_active = 0
WHERE stock_qty < 20;

SELECT product_name, stock_qty, is_active FROM products WHERE stock_qty = 0;

-- ---------- 4. DELETE ----------

-- Q8: delete the inactive products
DELETE FROM products
WHERE is_active = 0;

-- Final check: 9 products remain
SELECT product_id, product_name, price, stock_qty, is_active
FROM products
ORDER BY product_id;


-- =============================================================
-- Exercise B: Advanced Queries
-- =============================================================

-- Q1: most expensive first
SELECT product_name, price, stock_qty
FROM products
ORDER BY price DESC;

-- Q2: by category, then by name A-Z
SELECT product_name, category_id, price
FROM products
ORDER BY category_id ASC, product_name ASC;

-- Q3: top 5 most expensive products (exactly 5 rows)
SELECT product_name, price
FROM products
ORDER BY price DESC
LIMIT 5;

-- Q4: pagination, 3 items per page
-- Page 1: LIMIT 3 OFFSET 0 | Page 2: LIMIT 3 OFFSET 3 | Page 3: LIMIT 3 OFFSET 6
SELECT product_name, price
FROM products
ORDER BY price DESC
LIMIT 3 OFFSET 3;

-- Q5: names starting with 'S'
SELECT product_name, price
FROM products
WHERE product_name LIKE 'S%';

-- Q6: names containing "mac" in any case.
-- LOWER() makes the search case-insensitive even with a case-sensitive collation.
SELECT product_name, price
FROM products
WHERE LOWER(product_name) LIKE '%mac%';

-- Q7: number of products per category
SELECT c.category_name,
       COUNT(p.product_id) AS product_count
FROM products p
JOIN categories c ON p.category_id = c.category_id
GROUP BY c.category_name;

-- Q8: average, cheapest and most expensive price per category
SELECT c.category_name,
       ROUND(AVG(p.price), 2) AS avg_price,
       MIN(p.price)           AS min_price,
       MAX(p.price)           AS max_price
FROM products p
JOIN categories c ON p.category_id = c.category_id
GROUP BY c.category_name;

-- Q9: stock value per category (price x quantity), biggest first
SELECT c.category_name,
       SUM(p.price * p.stock_qty) AS total_value
FROM products p
JOIN categories c ON p.category_id = c.category_id
GROUP BY c.category_name
ORDER BY total_value DESC;

-- Q10: categories with more than 2 products.
-- HAVING filters groups after COUNT() is calculated; WHERE cannot do that.
SELECT c.category_name,
       COUNT(p.product_id) AS product_count
FROM products p
JOIN categories c ON p.category_id = c.category_id
GROUP BY c.category_name
HAVING product_count > 2;

-- Q11: categories whose average price is above 500
SELECT c.category_name,
       ROUND(AVG(p.price), 2) AS avg_price
FROM products p
JOIN categories c ON p.category_id = c.category_id
GROUP BY c.category_name
HAVING avg_price > 500;


-- =============================================================
-- Exercise C: Reporting (bonus)
-- =============================================================

-- Report 1: total inventory value of active products
SELECT 'Total Inventory'                              AS report_name,
       COUNT(*)                                       AS total_products,
       SUM(stock_qty)                                 AS total_units,
       CONCAT('$', FORMAT(SUM(price * stock_qty), 2)) AS total_value
FROM products
WHERE is_active = 1;

-- Report 2: products that need restocking (20 units or fewer), with a status label
SELECT p.product_name,
       p.stock_qty,
       c.category_name,
       CASE
           WHEN p.stock_qty = 0   THEN 'OUT OF STOCK'
           WHEN p.stock_qty <= 10 THEN 'LOW STOCK'
           WHEN p.stock_qty <= 20 THEN 'NEEDS RESTOCK'
           ELSE 'IN STOCK'
       END AS stock_status
FROM products p
JOIN categories c ON p.category_id = c.category_id
WHERE p.stock_qty <= 20
ORDER BY p.stock_qty ASC;

-- Report 3: rank products by price inside each category, using session variables.
-- The inner query sorts first (the big LIMIT stops the server from ignoring that ORDER BY),
-- then the variables count 1, 2, 3 ... and restart when the category changes.
SET @rank := 0, @current_cat := 0;

SELECT ranked.category_name,
       ranked.product_name,
       ranked.price,
       @rank := IF(@current_cat = ranked.category_id, @rank + 1, 1) AS price_rank,
       @current_cat := ranked.category_id                           AS category_id
FROM (
    SELECT c.category_name, p.category_id, p.product_name, p.price
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    ORDER BY c.category_name, p.price DESC
    LIMIT 18446744073709551615
) AS ranked;

-- Same report with a window function (MySQL 8 / MariaDB 10.2+), easier to read
SELECT c.category_name,
       p.product_name,
       p.price,
       ROW_NUMBER() OVER (PARTITION BY p.category_id ORDER BY p.price DESC) AS price_rank
FROM products p
JOIN categories c ON p.category_id = c.category_id
ORDER BY c.category_name, price_rank;

-- Report 4: how many products fall into each price range
SELECT CASE
           WHEN price < 100  THEN 'Under $100'
           WHEN price < 500  THEN '$100 - $499'
           WHEN price < 1000 THEN '$500 - $999'
           WHEN price < 1500 THEN '$1000 - $1499'
           ELSE '$1500+'
       END                                AS price_range,
       COUNT(*)                           AS product_count,
       CONCAT('$', FORMAT(MIN(price), 2)) AS min_price,
       CONCAT('$', FORMAT(MAX(price), 2)) AS max_price
FROM products
WHERE is_active = 1
GROUP BY price_range
ORDER BY MIN(price);

-- Report 5: one dashboard row per category (LEFT JOIN keeps empty categories)
-- Sorted by the numeric value; sorting by the formatted text would put "$9..." above "$80...".
SELECT c.category_name,
       COUNT(p.product_id)                                 AS num_products,
       CONCAT('$', FORMAT(AVG(p.price), 2))               AS avg_price,
       CONCAT('$', FORMAT(MIN(p.price), 2))               AS cheapest,
       CONCAT('$', FORMAT(MAX(p.price), 2))               AS most_expensive,
       SUM(p.stock_qty)                                    AS total_stock,
       CONCAT('$', FORMAT(SUM(p.price * p.stock_qty), 2)) AS inventory_value
FROM categories c
LEFT JOIN products p ON c.category_id = p.category_id AND p.is_active = 1
GROUP BY c.category_id, c.category_name
ORDER BY SUM(p.price * p.stock_qty) DESC;

-- Report 6: top 3 products by inventory value (a calculated column in ORDER BY)
SELECT p.product_name,
       p.price,
       p.stock_qty,
       CONCAT('$', FORMAT(p.price * p.stock_qty, 2)) AS inventory_value
FROM products p
WHERE p.is_active = 1
ORDER BY (p.price * p.stock_qty) DESC
LIMIT 3;
