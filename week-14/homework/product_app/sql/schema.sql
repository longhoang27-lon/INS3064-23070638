-- Name:       Pham Hoang Long
-- Student ID: 23070638
-- Date:       2026-12-20
-- Task:       Week 14 - Homework 14: Secured Product Management - schema and sample data
--             users (login, remember-me token), 5 categories, 24 products.
--             Demo account: username demo / password password123

DROP DATABASE IF EXISTS product_app;
CREATE DATABASE product_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE product_app;

CREATE TABLE users (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    username       VARCHAR(50)  NOT NULL UNIQUE,
    email          VARCHAR(100) NOT NULL UNIQUE,
    password       VARCHAR(255) NOT NULL,          -- password_hash() result, never plain text
    remember_token VARCHAR(255) NULL,              -- SHA-256 hash of the remember-me token
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_remember_token (remember_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    description TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(200)  NOT NULL,
    description TEXT,
    price       DECIMAL(10,2) NOT NULL,
    category_id INT,
    image       VARCHAR(255),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    -- Deleting a category keeps its products: their category_id becomes NULL
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Hash of "password123" made with password_hash($password, PASSWORD_DEFAULT)
INSERT INTO users (username, email, password) VALUES
('demo', 'demo@example.com', '$2y$10$cBKVEjJ6PNBF9.ngzlW9rea7YlsB6jTVUE3hcd/rXTecpCxEXesRi');

INSERT INTO categories (name, description) VALUES
('Laptops',     'Notebooks for study and work'),
('Phones',      'Smartphones and basic phones'),
('Accessories', 'Mice, keyboards, cables and more'),
('Books',       'Programming and design books'),
('Audio',       'Headphones and speakers');

INSERT INTO products (name, description, price, category_id) VALUES
('Dell Inspiron 15',          '15.6 inch, Core i5, 16 GB RAM',              649.00, 1),
('Lenovo ThinkPad E14',       'Business laptop with a great keyboard',      729.00, 1),
('MacBook Air M2',            '13.6 inch, 8 GB RAM, 256 GB SSD',            999.00, 1),
('ASUS VivoBook 14',          'Light laptop for students',                  479.00, 1),
('HP Pavilion 15',            'Ryzen 5, 512 GB SSD',                        589.00, 1),
('iPhone 15',                 '128 GB, black',                              799.00, 2),
('Samsung Galaxy A55',        '6.6 inch AMOLED, 128 GB',                    399.00, 2),
('Xiaomi Redmi Note 13',      'Budget phone with a big battery',            219.00, 2),
('Google Pixel 8a',           'Clean Android and a good camera',            499.00, 2),
('Nokia 105',                 'Basic phone, long battery life',              19.90, 2),
('Logitech M331 Mouse',       'Silent wireless mouse',                       24.99, 3),
('Keychron K2 Keyboard',      'Wireless mechanical keyboard',                89.00, 3),
('Anker USB-C Hub',           '7-in-1 hub with HDMI',                        35.50, 3),
('Laptop Stand',              'Aluminium, adjustable height',                29.00, 3),
('USB-C Cable 2m',            'Fast charging, braided',                       9.99, 3),
('PHP & MySQL Web Development','Classic guide to PHP and MySQL',             45.00, 4),
('Learning Web Design',       'HTML, CSS and JavaScript basics',             39.90, 4),
('Clean Code',                'A handbook of agile software craftsmanship',  37.50, 4),
('Don''t Make Me Think',      'A common sense approach to web usability',    32.00, 4),
('JavaScript: The Good Parts','The useful subset of JavaScript',             25.00, 4),
('Sony WH-1000XM5',           'Noise cancelling headphones',                349.00, 5),
('JBL Flip 6',                'Portable waterproof speaker',                119.00, 5),
('AirPods Pro 2',             'Wireless earbuds with ANC',                  249.00, 5),
('Marshall Emberton II',      'Compact speaker with 30+ hours of play',    169.00, 5);
