<?php
/**
 * Database connection (PDO).
 * XAMPP defaults: user "root", empty password.
 * Change the values below only if your MySQL setup is different.
 */
$DB_HOST = getenv('CCS_DB_HOST') ?: 'localhost';
$DB_NAME = 'campus_complaints';
$DB_USER = getenv('CCS_DB_USER') ?: 'root';
$DB_PASS = getenv('CCS_DB_PASS') !== false ? getenv('CCS_DB_PASS') : '';

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,   // real prepared statements
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('<h3>Database connection failed.</h3><p>Start MySQL in the XAMPP Control Panel and import database/campus_complaints.sql.</p>');
}
