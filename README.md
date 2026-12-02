# Product Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: product_db
Main table: products

## Setup
1. Place the project folder (product-system) in the local web server's document root (for example, htdocs in XAMPP).
2. Import database.sql using phpMyAdmin or the MySQL command line. It creates the database, the table, and three fictional sample records.
3. Open config.php and set the local credentials (`$username`, `$password`) supplied by your instructor. The database name is already set to `product_db`.
4. Open the local URL below.

## Local URL
http://localhost/product-system/index.php

## Features
Create, list, view, edit, delete (with POST confirmation), and case-specific validation.

Case rules: All fields required; price >= 0 with max 2 decimals; stock whole number >= 0.

All submitted values use PDO prepared statements, changes use POST, and saved text is escaped with htmlspecialchars. Missing or invalid IDs show "Record not found."
