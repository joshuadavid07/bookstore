-- ============================================
-- BOOKSTORE DATABASE
-- One-to-Many: ONE AUTHOR can have MANY BOOKS
-- ============================================

CREATE DATABASE IF NOT EXISTS bookstore_db;
USE bookstore_db;

-- TABLE 1: authors (the "one" side)
CREATE TABLE IF NOT EXISTS authors (
    author_id   INT AUTO_INCREMENT PRIMARY KEY,
    first_name  VARCHAR(100) NOT NULL,
    last_name   VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    nationality VARCHAR(100) NOT NULL,
    bio         TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABLE 2: books (the "many" side)
-- Each book belongs to ONE author via author_id (foreign key)
CREATE TABLE IF NOT EXISTS books (
    book_id     INT AUTO_INCREMENT PRIMARY KEY,
    author_id   INT NOT NULL,
    title       VARCHAR(200) NOT NULL,
    genre       VARCHAR(100) NOT NULL,
    price       DECIMAL(10,2) NOT NULL,
    stock       INT NOT NULL DEFAULT 0,
    published_year YEAR NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES authors(author_id) ON DELETE CASCADE
);

-- Sample data for authors
INSERT INTO authors (first_name, last_name, email, nationality, bio) VALUES
('Jose',  'Rizal',   'jose.rizal@bookstore.com',   'Filipino', 'National hero and novelist of the Philippines.'),
('F.',    'Fitzgerald', 'f.fitzgerald@bookstore.com', 'American', 'Author of The Great Gatsby.'),
('J.K.',  'Rowling',  'jk.rowling@bookstore.com',   'British',  'Author of the Harry Potter series.');

-- Sample data for books
INSERT INTO books (author_id, title, genre, price, stock, published_year) VALUES
(1, 'Noli Me Tangere',       'Historical Fiction', 350.00, 50, 1887),
(1, 'El Filibusterismo',     'Historical Fiction', 370.00, 45, 1891),
(2, 'The Great Gatsby',      'Classic Fiction',    420.00, 30, 1925),
(2, 'Tender is the Night',   'Classic Fiction',    400.00, 20, 1934),
(3, 'Harry Potter and the Sorcerer''s Stone', 'Fantasy', 599.00, 100, 1997),
(3, 'Harry Potter and the Chamber of Secrets','Fantasy', 599.00, 90,  1998);
