<?php
require_once __DIR__ . '/env.php';

$dbHost = env('DB_HOST', 'localhost');
$dbName = env('DB_NAME', 'real_estate_ai');
$dbUser = env('DB_USER', 'root');
$dbPass = env('DB_PASS', '');

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die('Database connection failed. Please check config/db.php and your .env settings.');
}
