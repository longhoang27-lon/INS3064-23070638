-- =============================================================
-- Name:       Pham Hoang Long
-- Student ID: 23070638
-- Date:       2026-12-03
-- Task:       Week 06 - In-class exercise: Database Design
--             File: session06_exercise.sql
--             Exercise A: Blog database (required)
--             Exercise B: E-commerce database (required)
--             Exercise C: Normalize This (bonus)
-- =============================================================


-- =============================================================
-- Exercise A: Blog Database Design
-- Relationships:
--   blog_users 1:N posts        categories 1:N posts
--   posts      1:N comments     blog_users 1:N comments
--   posts      N:N tags  (through the junction table post_tags)
-- =============================================================
DROP DATABASE IF EXISTS blog_db;
CREATE DATABASE blog_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog_db;

-- 1. Users who write posts and comments
CREATE TABLE blog_users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    email         VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,          -- long enough for password_hash() output
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Post categories
CREATE TABLE categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(60) NOT NULL UNIQUE               -- URL-friendly name, e.g. "web-dev"
) ENGINE=InnoDB;

-- 3. Posts: deleting a user deletes their posts (CASCADE);
--    deleting a category keeps the posts but clears category_id (SET NULL)
CREATE TABLE posts (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    category_id  INT NULL,
    title        VARCHAR(200) NOT NULL,
    slug         VARCHAR(220) NOT NULL UNIQUE,
    body         TEXT NOT NULL,
    status       ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    published_at DATETIME NULL,                     -- stays NULL while the post is a draft
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_posts_user
        FOREIGN KEY (user_id) REFERENCES blog_users(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_posts_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Comments: removed together with their post or their author
CREATE TABLE comments (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    post_id    INT NOT NULL,
    user_id    INT NOT NULL,
    body       TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comments_post
        FOREIGN KEY (post_id) REFERENCES posts(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_comments_user
        FOREIGN KEY (user_id) REFERENCES blog_users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Tags (keywords)
CREATE TABLE tags (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 6. Junction table for the N:N relationship posts <-> tags.
--    The composite primary key stops the same tag being added twice to one post.
CREATE TABLE post_tags (
    post_id INT NOT NULL,
    tag_id  INT NOT NULL,
    PRIMARY KEY (post_id, tag_id),
    CONSTRAINT fk_post_tags_post
        FOREIGN KEY (post_id) REFERENCES posts(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_post_tags_tag
        FOREIGN KEY (tag_id) REFERENCES tags(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- A little sample data to prove the foreign keys work
INSERT INTO blog_users (username, email, password_hash) VALUES
    ('long_ph', 'long@example.com', '$2y$10$examplehashexamplehashexamplehashexamplehashexampleha'),
    ('an_nv',   'an@example.com',   '$2y$10$examplehashexamplehashexamplehashexamplehashexampleha');

INSERT INTO categories (name, slug) VALUES
    ('Web Development', 'web-development'),
    ('Travel',          'travel');

INSERT INTO posts (user_id, category_id, title, slug, body, status, published_at) VALUES
    (1, 1, 'My first PHP page', 'my-first-php-page', 'Notes from week 1 of INS3064.', 'published', '2026-09-14 21:00:00'),
    (1, 1, 'Designing a database', 'designing-a-database', 'How I drew my first ERD.', 'draft', NULL),
    (2, 2, 'A weekend in Ha Long', 'a-weekend-in-ha-long', 'Photos and tips.', 'published', '2026-10-05 09:30:00');

INSERT INTO comments (post_id, user_id, body) VALUES
    (1, 2, 'Nice start!'),
    (3, 1, 'Looks beautiful.');

INSERT INTO tags (name, slug) VALUES
    ('PHP', 'php'), ('MySQL', 'mysql'), ('Design', 'design');

INSERT INTO post_tags (post_id, tag_id) VALUES
    (1, 1), (2, 2), (2, 3);

SHOW TABLES;
DESCRIBE posts;


-- =============================================================
-- Exercise B: E-commerce Database Design
-- Relationships:
--   customers 1:N orders     orders   1:N order_items
--   products  1:N order_items   categories 1:N products
--   categories 1:N categories (parent_id, for sub-categories)
-- =============================================================
DROP DATABASE IF EXISTS ecommerce_db;
CREATE DATABASE ecommerce_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce_db;

-- 1. Customers
CREATE TABLE customers (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL,
    phone      VARCHAR(20),
    address    VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_customers_email (email)           -- the unique index also speeds up lookups by email
) ENGINE=InnoDB;

-- 2. Categories with a self-reference: parent_id is NULL for top-level categories
CREATE TABLE categories (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    name      VARCHAR(100) NOT NULL,
    parent_id INT NULL,
    CONSTRAINT fk_categories_parent
        FOREIGN KEY (parent_id) REFERENCES categories(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3. Products
CREATE TABLE products (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    category_id    INT NULL,
    name           VARCHAR(200) NOT NULL,
    description    TEXT,
    price          DECIMAL(10,2) NOT NULL,          -- DECIMAL, not FLOAT, so money is exact
    stock_quantity INT NOT NULL DEFAULT 0,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_products_price CHECK (price >= 0),
    CONSTRAINT chk_products_stock CHECK (stock_quantity >= 0),
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Orders
CREATE TABLE orders (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    customer_id  INT NOT NULL,
    status       ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_orders_customer (customer_id),
    INDEX idx_orders_status (status),
    -- RESTRICT: a customer with orders cannot be deleted (order history must stay)
    CONSTRAINT fk_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Order items. unit_price is a copy of the price at the time of purchase,
--    so changing products.price later does not change old orders.
CREATE TABLE order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    CONSTRAINT chk_order_items_qty CHECK (quantity > 0),
    INDEX idx_order_items_order_product (order_id, product_id),
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Sample data
INSERT INTO customers (full_name, email, phone, address) VALUES
    ('Nguyen Van An', 'an@example.com',   '0912345678', 'Cau Giay, Ha Noi'),
    ('Tran Thi Binh', 'binh@example.com', '0987654321', 'Hai Chau, Da Nang');

INSERT INTO categories (name, parent_id) VALUES
    ('Electronics', NULL),
    ('Phones',      1),
    ('Laptops',     1),
    ('Books',       NULL);

INSERT INTO products (category_id, name, description, price, stock_quantity) VALUES
    (2, 'iPhone 15',       'Apple smartphone',            999.00, 20),
    (3, 'Dell XPS 13',     'Ultrabook',                  1199.00, 10),
    (4, 'Learning PHP',    'Beginner PHP book',            35.00, 50);

INSERT INTO orders (customer_id, status, total_amount) VALUES
    (1, 'delivered', 1069.00),
    (2, 'pending',   1199.00);

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
    (1, 1, 1, 999.00),
    (1, 3, 2,  35.00),
    (2, 2, 1, 1199.00);

SHOW TABLES;
DESCRIBE order_items;
SHOW CREATE TABLE order_items;


-- =============================================================
-- Exercise C: Normalize This (bonus)
--
-- 1NF: already OK - every cell holds a single value, no repeating groups.
-- 2NF: with the key (student_id, course_code) there are partial dependencies:
--      student_name, student_email depend only on student_id;
--      course_name, instructor_* depend only on course_code.
--      -> move them to students and courses.
-- 3NF: instructor_email depends on the instructor, which depends on the course
--      (course_code -> instructor -> instructor_email) = transitive dependency.
--      -> move instructors to their own table, courses keep only instructor_id.
-- =============================================================
DROP DATABASE IF EXISTS normalize_db;
CREATE DATABASE normalize_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE normalize_db;

-- Original flat table (kept for reference and as the data source)
CREATE TABLE raw_student_courses (
    student_id       INT,
    student_name     VARCHAR(100),
    student_email    VARCHAR(100),
    course_code      VARCHAR(10),
    course_name      VARCHAR(100),
    instructor_name  VARCHAR(100),
    instructor_email VARCHAR(100),
    grade            VARCHAR(5),
    semester         VARCHAR(10)
) ENGINE=InnoDB;

INSERT INTO raw_student_courses VALUES
(1, 'An Nguyen', 'an@vnu.edu.vn',   'CS101', 'Intro to CS',    'Dr. Tuan', 'tuan@vnu.edu.vn', 'A',  'Fall2024'),
(1, 'An Nguyen', 'an@vnu.edu.vn',   'MA201', 'Linear Algebra', 'Dr. Lan',  'lan@vnu.edu.vn',  'B+', 'Fall2024'),
(2, 'Binh Tran', 'binh@vnu.edu.vn', 'CS101', 'Intro to CS',    'Dr. Tuan', 'tuan@vnu.edu.vn', 'A-', 'Fall2024'),
(3, 'Chi Le',    'chi@vnu.edu.vn',  'CS101', 'Intro to CS',    'Dr. Tuan', 'tuan@vnu.edu.vn', 'B',  'Fall2024'),
(3, 'Chi Le',    'chi@vnu.edu.vn',  'PH100', 'Physics I',      'Dr. Hung', 'hung@vnu.edu.vn', 'A',  'Spr2025');

-- 1. Each student stored once
CREATE TABLE students (
    student_id    INT PRIMARY KEY,
    student_name  VARCHAR(100) NOT NULL,
    student_email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 2. Each instructor stored once, with a surrogate key
CREATE TABLE instructors (
    instructor_id    INT AUTO_INCREMENT PRIMARY KEY,
    instructor_name  VARCHAR(100) NOT NULL,
    instructor_email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 3. Each course stored once and points to its instructor
CREATE TABLE courses (
    course_code   VARCHAR(10) PRIMARY KEY,
    course_name   VARCHAR(100) NOT NULL,
    instructor_id INT NOT NULL,
    CONSTRAINT fk_courses_instructor
        FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Enrollments: only the facts that depend on the whole key (student + course)
CREATE TABLE enrollments (
    student_id  INT NOT NULL,
    course_code VARCHAR(10) NOT NULL,
    grade       VARCHAR(5),
    semester    VARCHAR(10) NOT NULL,
    PRIMARY KEY (student_id, course_code),
    CONSTRAINT fk_enrollments_student
        FOREIGN KEY (student_id) REFERENCES students(student_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_enrollments_course
        FOREIGN KEY (course_code) REFERENCES courses(course_code)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Fill the new tables from the flat table. DISTINCT removes the repeated rows.
INSERT INTO students (student_id, student_name, student_email)
SELECT DISTINCT student_id, student_name, student_email
FROM raw_student_courses;

INSERT INTO instructors (instructor_name, instructor_email)
SELECT DISTINCT instructor_name, instructor_email
FROM raw_student_courses;

-- Look up the new instructor_id by matching the email
INSERT INTO courses (course_code, course_name, instructor_id)
SELECT DISTINCT r.course_code, r.course_name, i.instructor_id
FROM raw_student_courses r
JOIN instructors i ON i.instructor_email = r.instructor_email;

INSERT INTO enrollments (student_id, course_code, grade, semester)
SELECT student_id, course_code, grade, semester
FROM raw_student_courses;

-- Verification (expected 3, 3, 3, 5)
SELECT COUNT(*) AS student_count    FROM students;
SELECT COUNT(*) AS instructor_count FROM instructors;
SELECT COUNT(*) AS course_count     FROM courses;
SELECT COUNT(*) AS enrollment_count FROM enrollments;

-- Rebuild the original 5 rows with JOINs
SELECT s.student_name, c.course_name, i.instructor_name, e.grade, e.semester
FROM enrollments e
JOIN students s    ON e.student_id = s.student_id
JOIN courses c     ON e.course_code = c.course_code
JOIN instructors i ON c.instructor_id = i.instructor_id
ORDER BY s.student_id, c.course_code;
