<?php
// Database configuration - update for your environment
$DB_HOST = '127.0.0.1';
$DB_NAME = 'ngs_security_ops';
$DB_USER = 'root';
$DB_PASS = '';           // Change this!
$DB_CHARSET = 'utf8mb4';

$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=$DB_CHARSET";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage() . 
        "\nPlease make sure MySQL is running and the database 'ngs_security_ops' exists (run database/schema.sql + seed.sql).");
}
