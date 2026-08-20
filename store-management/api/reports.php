<?php
/**
 * API Endpoint for Dashboard & Report Charts
 * Section 39 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/response.php';

// Ensure user is authorized Admin
if (!is_authenticated() || $_SESSION['role'] !== 'ADMIN') {
    json_error('Akses ditolak. Endpoint khusus Administrator.', 403);
}

$type = $_GET['type'] ?? 'sales';
$period = $_GET['period'] ?? '7days';

if ($type === 'sales') {
    $days = ($period === '30days') ? 30 : 7;
    $stmt = $pdo->prepare("
        SELECT DATE(created_at) as date, COALESCE(SUM(total), 0) as total_sales, COUNT(id) as total_orders
        FROM transactions
        WHERE created_at >= (NOW() - INTERVAL :days DAY) AND status = 'PAID'
        GROUP BY DATE(created_at)
        ORDER BY date ASC
    ");
    $stmt->bindValue(':days', (int)$days, PDO::PARAM_INT);
    $stmt->execute();
    $data = $stmt->fetchAll();
    json_success($data, 'Sales report chart data retrieved');
} elseif ($type === 'top_products') {
    $stmt = $pdo->query("
        SELECT p.name, p.sku, SUM(td.quantity) as total_sold, SUM(td.subtotal) as total_revenue
        FROM transaction_details td
        JOIN products p ON td.product_id = p.id
        JOIN transactions t ON td.transaction_id = t.id
        WHERE t.status = 'PAID'
        GROUP BY p.id
        ORDER BY total_sold DESC
        LIMIT 5
    ");
    $data = $stmt->fetchAll();
    json_success($data, 'Top products chart data retrieved');
} else {
    json_error('Tipe chart laporan tidak dikenali.');
}
