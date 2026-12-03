-- =============================================================
-- Name:       Pham Hoang Long
-- Student ID: 23070638
-- Date:       2026-12-03
-- Task:       Week 04 - In-class exercise: Introduction to MySQL
--             Exercise A: student_management (required)
--             Exercise B: shop_db (required)
--             Exercise C: library_db (bonus)
-- The whole file runs from top to bottom in phpMyAdmin (SQL tab / Import).
-- =============================================================


-- =============================================================
-- Exercise A: "Student Database"
-- =============================================================

-- Drop first so the script can be run again without errors
DROP DATABASE IF EXISTS student_management;
CREATE DATABASE student_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE student_management;

-- classes must exist before students, because students points to it
CREATE TABLE classes (
    class_id    INT          AUTO_INCREMENT PRIMARY KEY,
    class_name  VARCHAR(50)  NOT NULL UNIQUE,       -- no two classes with the same name
    room_number VARCHAR(10),
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE students (
    student_id  INT          AUTO_INCREMENT PRIMARY KEY,
    first_name  VARCHAR(50)  NOT NULL,
    last_name   VARCHAR(50)  NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,        -- one account per email
    dob         DATE,
    gender      ENUM('Male', 'Female', 'Other') NOT NULL DEFAULT 'Other',
    class_id    INT,                                  -- NULL = not assigned to a class yet
    gpa         DECIMAL(3,2) DEFAULT 0.00,            -- e.g. 3.75
    enrolled_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_students_gpa CHECK (gpa BETWEEN 0.00 AND 4.00),
    -- If a class is deleted the students stay, their class_id becomes NULL
    CONSTRAINT fk_students_class
        FOREIGN KEY (class_id) REFERENCES classes(class_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Check the structures
DESCRIBE classes;
DESCRIBE students;

-- Bonus: 2 classes and 5 students
INSERT INTO classes (class_name, room_number) VALUES
    ('Computer Science 101', 'A-201'),
    ('Web Development 201',  'B-305');

INSERT INTO students (first_name, last_name, email, dob, gender, class_id, gpa) VALUES
    ('Nguyen', 'Van An',   'an.nguyen@example.com',  '2005-05-15', 'Male',   1, 3.50),
    ('Tran',   'Thi Binh', 'binh.tran@example.com',  '2005-11-20', 'Female', 1, 3.75),
    ('Le',     'Van Cuong','cuong.le@example.com',   '2005-02-10', 'Male',   2, 3.20),
    ('Pham',   'Thi Dung', 'dung.pham@example.com',  '2004-08-30', 'Female', 2, 3.90),
    ('Hoang',  'Minh Em',  'em.hoang@example.com',   '2005-12-05', 'Other',  NULL, 2.80);

-- Verify the data
SELECT class_id, class_name, room_number FROM classes;
SELECT student_id, first_name, last_name, email, gender, class_id, gpa FROM students;


-- =============================================================
-- Exercise B: "Product Database"
-- =============================================================

DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE shop_db;

CREATE TABLE categories (
    category_id   INT          AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description   TEXT,
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id    INT            AUTO_INCREMENT PRIMARY KEY,
    product_name  VARCHAR(200)   NOT NULL,
    description   TEXT,
    price         DECIMAL(10,2)  NOT NULL DEFAULT 0.00,   -- DECIMAL keeps money exact
    stock_qty     INT            NOT NULL DEFAULT 0,
    category_id   INT,
    is_active     TINYINT(1)     NOT NULL DEFAULT 1,      -- 1 = on sale, 0 = hidden
    image_url     VARCHAR(500),
    created_at    TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_products_price CHECK (price >= 0),
    CONSTRAINT chk_products_stock CHECK (stock_qty >= 0),
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

DESCRIBE categories;
DESCRIBE products;

-- Bonus: 4 categories and 8 products
INSERT INTO categories (category_name, description) VALUES
    ('Laptops',     'Portable computers for work and gaming'),
    ('Smartphones', 'Mobile phones with smart features'),
    ('Accessories', 'Computer and phone accessories'),
    ('Audio',       'Headphones, speakers, and audio equipment');

INSERT INTO products (product_name, description, price, stock_qty, category_id) VALUES
    ('MacBook Air M2',     'Apple laptop with M2 chip',       1299.00,  25, 1),
    ('Dell XPS 15',        '15-inch premium laptop',          1499.00,  15, 1),
    ('iPhone 15',          'Apple smartphone A16 chip',        999.00,  50, 2),
    ('Samsung Galaxy S24', 'Samsung flagship phone',           849.00,  40, 2),
    ('Logitech MX Master', 'Wireless ergonomic mouse',          99.00, 100, 3),
    ('USB-C Hub 7-in-1',   'Multi-port adapter',                49.00, 200, 3),
    ('AirPods Pro',        'Apple wireless earbuds with ANC',  249.00,  60, 4),
    ('Sony WH-1000XM5',    'Noise-cancelling headphones',      349.00,  30, 4);

SELECT category_id, category_name, description FROM categories;
SELECT product_id, product_name, price, stock_qty, category_id, is_active FROM products;


-- =============================================================
-- Exercise C: "Library Database" (bonus)
-- =============================================================

DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE library_db;

CREATE TABLE books (
    book_id          INT           AUTO_INCREMENT PRIMARY KEY,
    title            VARCHAR(300)  NOT NULL,
    author           VARCHAR(200)  NOT NULL,
    isbn             VARCHAR(20)   NOT NULL UNIQUE,
    publisher        VARCHAR(200),
    publish_year     YEAR,
    genre            VARCHAR(100),
    total_copies     INT           NOT NULL DEFAULT 1,
    available_copies INT           NOT NULL DEFAULT 1,
    created_at       TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    -- cannot lend more copies than the library owns
    CONSTRAINT chk_books_copies CHECK (available_copies >= 0 AND available_copies <= total_copies)
) ENGINE=InnoDB;

CREATE TABLE members (
    member_id       INT           AUTO_INCREMENT PRIMARY KEY,
    first_name      VARCHAR(50)   NOT NULL,
    last_name       VARCHAR(50)   NOT NULL,
    email           VARCHAR(100)  NOT NULL UNIQUE,
    phone           VARCHAR(15),
    address         TEXT,
    membership_date DATE          NOT NULL DEFAULT (CURRENT_DATE),
    is_active       TINYINT(1)    NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- Junction / transaction table between books and members
CREATE TABLE borrowings (
    borrowing_id INT  AUTO_INCREMENT PRIMARY KEY,
    book_id      INT  NOT NULL,
    member_id    INT  NOT NULL,
    borrow_date  DATE NOT NULL DEFAULT (CURRENT_DATE),
    due_date     DATE NOT NULL,
    return_date  DATE DEFAULT NULL,                    -- NULL = not returned yet
    status       ENUM('borrowed', 'returned', 'overdue') NOT NULL DEFAULT 'borrowed',
    CONSTRAINT chk_borrowings_due CHECK (due_date >= borrow_date),
    -- RESTRICT: a book or member that still has borrowings cannot be deleted
    CONSTRAINT fk_borrowings_book
        FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_borrowings_member
        FOREIGN KEY (member_id) REFERENCES members(member_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

DESCRIBE books;
DESCRIBE members;
DESCRIBE borrowings;

-- Bonus: 5 books, 3 members, 5 borrowings
INSERT INTO books (title, author, isbn, publisher, publish_year, genre, total_copies, available_copies) VALUES
    ('The Great Gatsby',      'F. Scott Fitzgerald', '978-0743273565', 'Scribner',       1925, 'Fiction',     3, 2),
    ('To Kill a Mockingbird', 'Harper Lee',          '978-0061120084', 'HarperCollins',  1960, 'Fiction',     5, 3),
    ('1984',                  'George Orwell',       '978-0451524935', 'Signet',         1949, 'Dystopian',   4, 4),
    ('Clean Code',            'Robert C. Martin',    '978-0132350884', 'Prentice Hall',  2008, 'Programming', 2, 1),
    ('Design Patterns',       'Gang of Four',        '978-0201633610', 'Addison-Wesley', 1994, 'Programming', 2, 2);

INSERT INTO members (first_name, last_name, email, phone) VALUES
    ('Nguyen', 'Van An',   'an.nguyen@example.com', '0912345678'),
    ('Tran',   'Thi Binh', 'binh.tran@example.com', '0987654321'),
    ('Le',     'Van Cuong','cuong.le@example.com',  '0901234567');

INSERT INTO borrowings (book_id, member_id, borrow_date, due_date, return_date, status) VALUES
    (1, 1, '2026-11-05', '2026-11-19', NULL,         'borrowed'),
    (2, 1, '2026-10-20', '2026-11-03', '2026-11-02', 'returned'),
    (4, 2, '2026-11-10', '2026-11-24', NULL,         'borrowed'),
    (1, 3, '2026-11-08', '2026-11-22', NULL,         'borrowed'),
    (5, 3, '2026-10-15', '2026-10-29', '2026-11-05', 'overdue');

SELECT book_id, title, author, total_copies, available_copies FROM books;
SELECT member_id, first_name, last_name, email, membership_date FROM members;
SELECT borrowing_id, book_id, member_id, borrow_date, due_date, return_date, status FROM borrowings;
