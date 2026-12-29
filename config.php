<?php
declare(strict_types=1);

// XAMPP defaults work locally. Set these environment variables on your host.
$dbHost = getenv('PHOTO_DB_HOST') ?: '127.0.0.1';
$dbPort = getenv('PHOTO_DB_PORT') ?: '3306';
$dbName = getenv('PHOTO_DB_NAME') ?: 'photo_competition';
$dbUser = getenv('PHOTO_DB_USER') ?: 'root';
$dbPass = getenv('PHOTO_DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('Photography competition database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('The database is not connected yet. Import database.sql and check config.php.');
}
