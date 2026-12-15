-- =============================================================
-- Name:       Pham Hoang Long
-- Student ID: 23070638
-- Date:       2026-12-15
-- Task:       Week 11 - Homework 11: OOP + MVC Contact Manager - database setup (same as Homework 10)
--             Creates contact_manager.contacts with 6 sample contacts.
-- =============================================================

DROP DATABASE IF EXISTS contact_manager;
CREATE DATABASE contact_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE contact_manager;

CREATE TABLE contacts (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) UNIQUE,                    -- no two contacts with the same email
    phone      VARCHAR(20),
    group_name VARCHAR(50) DEFAULT 'General',          -- Family, Friends, Work, Other, General
    notes      TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO contacts (name, email, phone, group_name, notes) VALUES
    ('Nguyễn Văn An',    'an.nguyen@example.com',   '0912345601', 'Friends', 'Classmate from INS3064.'),
    ('Trần Thị Bình',    'binh.tran@example.com',   '0912345602', 'Work',    'Project partner for the midterm.'),
    ('Lê Hoàng Cường',   'cuong.le@example.com',    '0912345603', 'Family',  'Cousin, lives in Da Nang.'),
    ('Phạm Thu Dung',    'dung.pham@example.com',   '0912345604', 'General', NULL),
    ('Hoàng Minh Đức',   'duc.hoang@example.com',   '0912345605', 'Friends', 'Football team on Saturday.'),
    ('Vũ Ngọc Hà',       'ha.vu@example.com',       '0912345606', 'Other',   'Met at the IELTS class.');
