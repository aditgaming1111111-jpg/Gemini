<?php
/**
 * Warehouse Purchases List
 * Section 15 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';

require_role('WAREHOUSE');

$page_title = 'Pembelian Barang';
$page_heading = 'Riwayat Pembelian & Restock Barang';

$stmt = $pdo->query("
    SELECT p.*, s.name as supplier_name, u.full_name as warehouse_staff 
    FROM purchases p 
    JOIN suppliers s ON p.supplier_id = s.id 
    JOIN users u ON p.warehouse_id = u.id 
    ORDER BY p.created_at DESC
");
$purchases = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <p class="text-xs text-neutral-500">Histori faktur pembelian barang masuk dari pemasok resmi.</p>
    <a href="purchase-create.php" class="btn btn-black flex items-center gap-1.5 shadow-xs">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        <span>Input Pembelian Baru</span>
    </a>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>No. Pembelian</th>
                <th>Tanggal</th>
                <th>Supplier</th>
                <th>Staff Gudang</th>
                <th class="text-right">Total Biaya</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($purchases)): ?>
                <tr><td colspan="6" class="text-center py-8 text-neutral-400">Belum ada transaksi pembelian.</td></tr>
            <?php else: ?>
                <?php foreach ($purchases as $p): ?>
                    <tr>
                        <td class="font-mono font-bold text-neutral-900"><?php echo htmlspecialchars($p['purchase_number']); ?></td>
                        <td class="text-neutral-500 text-[11px]"><?php echo date('d M Y, H:i', strtotime($p['created_at'])); ?></td>
                        <td class="font-medium text-neutral-900"><?php echo htmlspecialchars($p['supplier_name']); ?></td>
                        <td><?php echo htmlspecialchars($p['warehouse_staff']); ?></td>
                        <td class="text-right font-semibold text-neutral-900">Rp <?php echo number_format($p['total'], 0, ',', '.'); ?></td>
                        <td><span class="badge badge-active"><?php echo $p['status']; ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
