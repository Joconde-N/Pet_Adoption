<?php
// (Contents are the same as the previous response)
// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'petadopt_db');
define('DB_USER', 'root'); // Change this to a less privileged user in production
define('DB_PASS', ''); // Change this to your database password

// DSN (Data Source Name)
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

try {
    // Create a PDO instance
    $pdo = new PDO($dsn, DB_USER, DB_PASS);

    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // Fetch as associative array by default

    // Optional: Set character set for the connection
    $pdo->exec("SET NAMES utf8mb4");

} catch (PDOException $e) {
    // In a real application, you would log this error and display a user-friendly message
    // For development, you can display the error:
    die("Database connection failed: " . $e->getMessage());
}
?>