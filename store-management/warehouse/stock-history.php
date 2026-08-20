<?php
/**
 * Warehouse Stock Movement History (Audit Trail)
 * Section 16 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';

require_role('WAREHOUSE');

$page_title = 'Riwayat Pergerakan Stok';
$page_heading = 'Histori Mutasi Stok (Stock Movements)';

$filter_type = $_GET['type'] ?? '';

$sql = "
    SELECT sm.*, p.name as product_name, p.sku, p.unit, u.full_name as user_name 
    FROM stock_movements sm
    JOIN products p ON sm.product_id = p.id
    JOIN users u ON sm.user_id = u.id
    WHERE 1=1
";
$params = [];

if (!empty($filter_type)) {
    $sql .= " AND sm.type = :type";
    $params[':type'] = $filter_type;
}

$sql .= " ORDER BY sm.created_at DESC LIMIT 100";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$movements = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="card mb-6">
    <form method="GET" action="stock-history.php" class="flex items-end gap-3 text-xs">
        <div>
            <label class="block font-semibold text-neutral-600 mb-1">Filter Tipe Pergerakan</label>
            <select name="type" onchange="this.form.submit()" class="px-3 py-2 border border-neutral-300 rounded-lg bg-white">
                <option value="">Semua Pergerakan (ALL)</option>
                <option value="SALE" <?php echo $filter_type === 'SALE' ? 'selected' : ''; ?>>SALE (Penjualan Kasir)</option>
                <option value="PURCHASE" <?php echo $filter_type === 'PURCHASE' ? 'selected' : ''; ?>>PURCHASE (Barang Masuk)</option>
                <option value="ADJUSTMENT" <?php echo $filter_type === 'ADJUSTMENT' ? 'selected' : ''; ?>>ADJUSTMENT (Stock Opname)</option>
                <option value="RETURN" <?php echo $filter_type === 'RETURN' ? 'selected' : ''; ?>>RETURN (Retur)</option>
                <option value="VOID" <?php echo $filter_type === 'VOID' ? 'selected' : ''; ?>>VOID (Koreksi)</option>
            </select>
        </div>
        <a href="stock-history.php" class="btn btn-white !py-2">Reset</a>
    </form>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Produk</th>
                <th>Tipe</th>
                <th class="text-right">Perubahan</th>
                <th class="text-right">Stok Sebelum</th>
                <th class="text-right">Stok Sesudah</th>
                <th>No. Referensi</th>
                <th>Oleh</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($movements)): ?>
                <tr><td colspan="9" class="text-center py-8 text-neutral-400">Belum ada riwayat mutasi stok.</td></tr>
            <?php else: ?>
                <?php foreach ($movements as $m): ?>
                    <tr>
                        <td class="font-mono text-neutral-500 text-[11px]"><?php echo date('d M Y, H:i', strtotime($m['created_at'])); ?></td>
                        <td>
                            <div class="font-semibold text-neutral-900"><?php echo htmlspecialchars($m['product_name']); ?></div>
                            <div class="font-mono text-[10px] text-neutral-400"><?php echo htmlspecialchars($m['sku']); ?></div>
                        </td>
                        <td>
                            <span class="badge <?php echo $m['type'] === 'SALE' ? 'badge-warning' : ($m['type'] === 'PURCHASE' ? 'badge-active' : 'badge-neutral'); ?>">
                                <?php echo $m['type']; ?>
                            </span>
                        </td>
                        <td class="text-right font-bold <?php echo $m['quantity'] > 0 ? 'text-emerald-600' : 'text-red-600'; ?>">
                            <?php echo ($m['quantity'] > 0 ? '+' : '') . $m['quantity']; ?>
                        </td>
                        <td class="text-right text-neutral-500"><?php echo $m['stock_before']; ?></td>
                        <td class="text-right font-semibold text-neutral-900"><?php echo $m['stock_after']; ?></td>
                        <td class="font-mono text-[11px] text-neutral-700"><?php echo htmlspecialchars($m['reference_id'] ?? '-'); ?></td>
                        <td class="text-xs text-neutral-600"><?php echo htmlspecialchars($m['user_name']); ?></td>
                        <td class="text-xs text-neutral-500 max-w-xs truncate"><?php echo htmlspecialchars($m['note'] ?? '-'); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
