CREATE DATABASE IF NOT EXISTS product_db;
USE product_db;

DROP TABLE IF EXISTS products;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL
);

-- Fictional sample records
INSERT INTO products (product_name, category, price, stock) VALUES
    ('Notebook', 'School Supplies', 45.50, 20),
    ('Ballpoint Pen (Blue)', 'School Supplies', 8.00, 150),
    ('Scientific Calculator', 'Electronics', 620.75, 0);
