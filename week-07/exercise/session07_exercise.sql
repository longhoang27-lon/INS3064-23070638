-- =============================================================
-- Name:       Pham Hoang Long
-- Student ID: 23070638
-- Date:       2026-12-03
-- Task:       Week 07 - In-class exercise: Advanced SQL
--             File: session07_exercise.sql
--             Setup script, then Exercise A (JOINs), Exercise B (reports)
--             and Exercise C (complex queries, bonus).
-- My rule for money: revenue only counts orders that are NOT 'cancelled'
-- (a cancelled order was never paid). Pending orders are counted because
-- the customer has committed to them.
-- =============================================================


-- =============================================================
-- Setup: shop_db with sample data (from the exercise sheet)
-- =============================================================

DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    city VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATE NOT NULL,
    status ENUM('pending','shipped','delivered','cancelled') DEFAULT 'pending',
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Seed data
INSERT INTO customers (full_name, email, city) VALUES
('An Nguyen',   'an@gmail.com',    'Hanoi'),
('Binh Tran',   'binh@gmail.com',  'Hanoi'),
('Chi Le',      'chi@gmail.com',   'HCMC'),
('Dung Pham',   'dung@gmail.com',  'Da Nang'),
('Emi Hoang',   'emi@gmail.com',   'HCMC'),
('Giang Vo',    'giang@gmail.com', 'Hue');

INSERT INTO categories (name, slug) VALUES
('Electronics', 'electronics'),
('Clothing',    'clothing'),
('Books',       'books'),
('Sports',      'sports'),
('Toys',        'toys');

INSERT INTO products (category_id, name, price, stock) VALUES
(1, 'Laptop',         1200.00, 15),
(1, 'Smartphone',      800.00, 30),
(1, 'Headphones',       50.00, 100),
(2, 'T-Shirt',          15.00, 200),
(2, 'Jeans',            40.00, 80),
(2, 'Jacket',           85.00, 40),
(3, 'PHP Programming',  35.00, 50),
(3, 'MySQL Cookbook',    45.00, 30),
(4, 'Football',         25.00, 60),
(4, 'Tennis Racket',    95.00, 20);

INSERT INTO orders (customer_id, order_date, status) VALUES
(1, '2024-09-15', 'delivered'),
(1, '2024-10-01', 'delivered'),
(2, '2024-09-20', 'shipped'),
(2, '2024-11-05', 'delivered'),
(3, '2024-10-10', 'delivered'),
(3, '2024-10-25', 'pending'),
(4, '2024-11-01', 'cancelled'),
(5, '2024-11-10', 'delivered'),
(5, '2024-11-15', 'shipped'),
(5, '2024-12-01', 'pending');

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1,  1, 1, 1200.00),  -- An buys Laptop
(1,  3, 2,   50.00),  -- An buys 2 Headphones
(2,  2, 1,  800.00),  -- An buys Smartphone
(2,  7, 1,   35.00),  -- An buys PHP Programming
(3,  4, 3,   15.00),  -- Binh buys 3 T-Shirts
(3,  8, 1,   45.00),  -- Binh buys MySQL Cookbook
(4,  9, 2,   25.00),  -- Binh buys 2 Footballs
(5,  1, 1, 1200.00),  -- Chi buys Laptop
(5,  5, 2,   40.00),  -- Chi buys 2 Jeans
(6,  6, 1,   85.00),  -- Chi buys Jacket (pending)
(7,  9, 1,   25.00),  -- Dung buys Football (cancelled)
(8,  2, 1,  800.00),  -- Emi buys Smartphone
(8, 10, 1,   95.00),  -- Emi buys Tennis Racket
(9,  7, 2,   35.00),  -- Emi buys 2 PHP Programming
(10, 3, 1,   50.00),  -- Emi buys Headphones
(10, 4, 5,   15.00);  -- Emi buys 5 T-Shirts


-- =============================================================
-- Exercise A: JOIN Queries
-- =============================================================

-- Query 1: every order with the customer's name and city.
-- INNER JOIN keeps only orders that have a matching customer (10 rows).
SELECT o.id AS order_id,
       o.order_date,
       o.status,
       c.full_name,
       c.city
FROM orders o
INNER JOIN customers c ON o.customer_id = c.id
ORDER BY o.id;

-- Query 2: all products with their category name.
-- LEFT JOIN keeps a product even if category_id is NULL (category_name is then NULL).
SELECT p.name AS product_name,
       p.price,
       cat.name AS category_name
FROM products p
LEFT JOIN categories cat ON p.category_id = cat.id
ORDER BY p.id;

-- Query 3: categories that have no products at all.
-- After the LEFT JOIN, a category without products has p.id = NULL. Expected: 5 | Toys
SELECT cat.id AS category_id,
       cat.name AS category_name
FROM categories cat
LEFT JOIN products p ON p.category_id = cat.id
WHERE p.id IS NULL;

-- Query 4: each order line with product, category and line total (quantity x unit_price)
SELECT oi.order_id,
       p.name        AS product_name,
       cat.name      AS category_name,
       oi.quantity,
       oi.unit_price,
       oi.quantity * oi.unit_price AS line_total
FROM order_items oi
INNER JOIN products p        ON oi.product_id = p.id
LEFT JOIN categories cat     ON p.category_id = cat.id
ORDER BY oi.order_id, oi.id;

-- Query 5: every customer with the number of orders they placed.
-- COUNT(o.id) ignores NULL, so Giang Vo (no orders) shows 0.
SELECT c.full_name,
       COUNT(o.id) AS order_count
FROM customers c
LEFT JOIN orders o ON o.customer_id = c.id
GROUP BY c.id, c.full_name
ORDER BY c.id;

-- Query 6: products that never appear in order_items (LEFT JOIN + IS NULL).
-- With the sample data all 10 products have been ordered at least once,
-- so the correct result is an empty set. Adding a new product would make it appear here.
SELECT p.id AS product_id,
       p.name AS product_name,
       p.price
FROM products p
LEFT JOIN order_items oi ON oi.product_id = p.id
WHERE oi.id IS NULL
ORDER BY p.id;


-- =============================================================
-- Exercise B: Reporting with Aggregate Functions
-- =============================================================

-- Query 1: revenue per category, biggest first (cancelled orders excluded).
-- Toys has no products, so it cannot have revenue and does not appear.
SELECT cat.name AS category_name,
       SUM(oi.quantity * oi.unit_price) AS total_revenue
FROM order_items oi
INNER JOIN orders o      ON oi.order_id = o.id
INNER JOIN products p    ON oi.product_id = p.id
INNER JOIN categories cat ON p.category_id = cat.id
WHERE o.status <> 'cancelled'
GROUP BY cat.id, cat.name
ORDER BY total_revenue DESC;

-- Query 2: top 5 customers by total spending
SELECT c.full_name,
       SUM(oi.quantity * oi.unit_price) AS total_spent,
       COUNT(DISTINCT o.id)             AS order_count
FROM customers c
INNER JOIN orders o       ON o.customer_id = c.id
INNER JOIN order_items oi ON oi.order_id = o.id
WHERE o.status <> 'cancelled'
GROUP BY c.id, c.full_name
ORDER BY total_spent DESC
LIMIT 5;

-- Query 3: average order value per customer.
-- The derived table first works out the total of each order,
-- then the outer query averages those totals per customer.
SELECT c.full_name,
       COUNT(t.order_id)          AS num_orders,
       ROUND(AVG(t.order_total), 2) AS avg_order_value
FROM customers c
INNER JOIN (
    SELECT o.id AS order_id,
           o.customer_id,
           SUM(oi.quantity * oi.unit_price) AS order_total
    FROM orders o
    INNER JOIN order_items oi ON oi.order_id = o.id
    WHERE o.status <> 'cancelled'
    GROUP BY o.id, o.customer_id
) AS t ON t.customer_id = c.id
GROUP BY c.id, c.full_name
ORDER BY avg_order_value DESC;

-- Query 4: revenue per month (YYYY-MM)
SELECT DATE_FORMAT(o.order_date, '%Y-%m') AS month,
       SUM(oi.quantity * oi.unit_price)  AS monthly_revenue
FROM orders o
INNER JOIN order_items oi ON oi.order_id = o.id
WHERE o.status <> 'cancelled'
GROUP BY DATE_FORMAT(o.order_date, '%Y-%m')
ORDER BY month;

-- Query 5: categories whose average product price is above $50.
-- The condition is on AVG(), so it must be in HAVING, not WHERE.
SELECT cat.name                 AS category_name,
       ROUND(AVG(p.price), 2)   AS avg_price,
       COUNT(p.id)              AS product_count
FROM categories cat
INNER JOIN products p ON p.category_id = cat.id
GROUP BY cat.id, cat.name
HAVING AVG(p.price) > 50
ORDER BY avg_price DESC;


-- =============================================================
-- Exercise C: Complex Queries (bonus)
-- =============================================================

-- Query 1: month-over-month revenue growth.
-- A CTE builds the monthly totals; LAG() reads the previous month's value.
-- The first month has no previous month, so both columns are NULL.
WITH monthly AS (
    SELECT DATE_FORMAT(o.order_date, '%Y-%m') AS month,
           SUM(oi.quantity * oi.unit_price)  AS monthly_revenue
    FROM orders o
    INNER JOIN order_items oi ON oi.order_id = o.id
    WHERE o.status <> 'cancelled'
    GROUP BY DATE_FORMAT(o.order_date, '%Y-%m')
)
SELECT month,
       monthly_revenue,
       LAG(monthly_revenue) OVER (ORDER BY month) AS prev_month_revenue,
       ROUND((monthly_revenue - LAG(monthly_revenue) OVER (ORDER BY month))
             / LAG(monthly_revenue) OVER (ORDER BY month) * 100, 1) AS growth_pct
FROM monthly
ORDER BY month;

-- Query 2: customers who bought from EVERY category ("relational division").
-- Double NOT EXISTS: there is no category for which this customer has no purchase.
-- Cancelled orders do not count as a purchase. Toys has no products, so with the
-- sample data nobody can buy from every category and the result is empty.
SELECT c.id AS customer_id,
       c.full_name
FROM customers c
WHERE NOT EXISTS (
    SELECT 1
    FROM categories cat
    WHERE NOT EXISTS (
        SELECT 1
        FROM orders o
        INNER JOIN order_items oi ON oi.order_id = o.id
        INNER JOIN products p     ON p.id = oi.product_id
        WHERE o.customer_id = c.id
          AND o.status <> 'cancelled'
          AND p.category_id = cat.id
    )
);

-- Same question with GROUP BY + HAVING, but only over categories that HAVE products
-- (a more useful business question, because nobody can buy from an empty category).
-- Result: Emi Hoang, who bought Electronics, Clothing, Books and Sports.
SELECT c.id AS customer_id,
       c.full_name,
       COUNT(DISTINCT p.category_id) AS categories_bought
FROM customers c
INNER JOIN orders o       ON o.customer_id = c.id AND o.status <> 'cancelled'
INNER JOIN order_items oi ON oi.order_id = o.id
INNER JOIN products p     ON p.id = oi.product_id
GROUP BY c.id, c.full_name
HAVING COUNT(DISTINCT p.category_id) = (SELECT COUNT(DISTINCT category_id) FROM products);
