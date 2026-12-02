<?php
// Database settings. Replace the credentials with the ones supplied by your instructor.
$host = 'localhost';
$dbName = 'product_db';
$username = 'root';   // YOUR_LOCAL_DB_USER
$password = '';       // YOUR_LOCAL_DB_PASSWORD

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Check config.php.');
}
