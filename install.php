<?php
$host = 'mysql';
$dbname = 'school_db'; // change to your database name
$user = 'root';        // change to your DB username
$pass = 'root';            // change to your DB password

try {
    // Connect to MySQL server
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    echo "Database created successfully.<br>";

    // Select the database
    $pdo->exec("USE `$dbname`");

    // Create the students table
    $sql = "
    CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        age INT NOT NULL,
        contact VARCHAR(50),
        class VARCHAR(50),
        email VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
    ";

    $pdo->exec($sql);
    echo "Table 'students' created successfully.<br>";

} catch (PDOException $e) {
    die("DB ERROR: " . $e->getMessage());
}
