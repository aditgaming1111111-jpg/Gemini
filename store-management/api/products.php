<?php
/**
 * API Endpoint for Product Search & Scan
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/response.php';

require_auth();

$q = trim($_GET['q'] ?? '');

if (empty($q)) {
    $stmt = $pdo->query("SELECT id, sku, barcode, name, selling_price, stock, unit, status FROM products WHERE status = 'ACTIVE' LIMIT 50");
    $data = $stmt->fetchAll();
    json_success($data);
}

$stmt = $pdo->prepare("
    SELECT id, sku, barcode, name, selling_price, stock, unit, status 
    FROM products 
    WHERE status = 'ACTIVE' 
      AND (name LIKE :q OR sku LIKE :q OR barcode = :raw)
    LIMIT 30
");
$stmt->execute([
    ':q'   => "%{$q}%",
    ':raw' => $q
]);
$data = $stmt->fetchAll();

json_success($data, 'Search results');
