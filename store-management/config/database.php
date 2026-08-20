<?php
/**
 * Database Connection using PDO with Prepared Statements & Transaction Support
 * Section 36 PRD
 */

$host = 'localhost';
$db   = 'store_management';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Write detailed error to secure log, never reveal raw SQL state to user
    error_log("Database Connection Error: " . $e->getMessage());
    die(json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan koneksi database. Silakan periksa konfigurasi server Anda.'
    ]));
}

return $pdo;
