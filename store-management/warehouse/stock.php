<?php
/**
 * Warehouse Stock Overview & Manual Adjustment
 * Section 11, 16, 53 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/activity.php';
require_once __DIR__ . '/../core/csrf.php';

require_role('WAREHOUSE');

$page_title = 'Monitoring Stok';
$page_heading = 'Monitoring & Penyesuaian Stok';

// Handle Stock Adjustment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'adjust_stock') {
    validate_csrf_token();
    $prod_id = (int)($_POST['product_id'] ?? 0);
    $adj_type = $_POST['adj_type'] ?? 'ADJUSTMENT'; // ADJUSTMENT, RETURN, VOID
    $qty_diff = (int)($_POST['quantity_diff'] ?? 0); // e.g. +5 or -3
    $note = trim($_POST['note'] ?? 'Penyesuaian stok opname manual');

    try {
        $pdo->beginTransaction();

        $stmtProd = $pdo->prepare("SELECT id, sku, name, stock FROM products WHERE id = :id FOR UPDATE");
        $stmtProd->execute([':id' => $prod_id]);
        $prod = $stmtProd->fetch();

        if (!$prod) {
            throw new Exception("Produk tidak ditemukan.");
        }

        $stock_before = $prod['stock'];
        $stock_after = $stock_before + $qty_diff;

        if ($stock_after < 0) {
            throw new Exception("Stok tidak boleh bernilai negatif (Sisa saat ini: {$stock_before}).");
        }

        $stmtUpd = $pdo->prepare("UPDATE products SET stock = :s WHERE id = :id");
        $stmtUpd->execute([':s' => $stock_after, ':id' => $prod_id]);

        log_stock_movement(
            $prod_id,
            $_SESSION['user_id'],
            $adj_type,
            $qty_diff,
            $stock_before,
            $stock_after,
            'OPNAME-' . date('Ymd'),
            $note
        );

        log_activity(
            $_SESSION['user_id'],
            $_SESSION['role'],
            'STOCK_ADJUSTMENT',
            'WAREHOUSE',
            "Penyesuaian stok {$prod['sku']} ({$prod['name']}): {$stock_before} -> {$stock_after} ({$qty_diff}). Alasan: {$note}"
        );

        $pdo->commit();
        $_SESSION['flash_success'] = "Stok {$prod['name']} berhasil diperbarui menjadi {$stock_after}.";
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $_SESSION['flash_error'] = $e->getMessage();
    }
    header("Location: stock.php");
    exit();
}

$stmt = $pdo->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.stock ASC
");
$products = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th class="text-right">Stok Fisik</th>
                <th class="text-right">Min. Batas</th>
                <th>Status Stok</th>
                <th class="text-right">Penyesuaian (Opname)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td class="font-mono font-bold text-neutral-900"><?php echo htmlspecialchars($p['sku']); ?></td>
                    <td class="font-medium text-neutral-900"><?php echo htmlspecialchars($p['name']); ?></td>
                    <td><?php echo htmlspecialchars($p['category_name'] ?? '-'); ?></td>
                    <td class="text-right font-bold text-sm"><?php echo $p['stock']; ?> <?php echo htmlspecialchars($p['unit']); ?></td>
                    <td class="text-right text-neutral-400"><?php echo $p['minimum_stock']; ?></td>
                    <td>
                        <?php if ($p['stock'] <= 0): ?>
                            <span class="badge badge-inactive">HABIS</span>
                        <?php elseif ($p['stock'] <= $p['minimum_stock']): ?>
                            <span class="badge badge-warning">MENIPIS</span>
                        <?php else: ?>
                            <span class="badge badge-active">AMAN</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-right">
                        <button type="button" onclick="openAdjustModal(<?php echo $p['id']; ?>, '<?php echo htmlspecialchars(addslashes($p['name'])); ?>', <?php echo $p['stock']; ?>)" class="btn btn-white !py-1 !px-2.5 text-[11px]">
                            Sesuaikan Stok
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Adjustment -->
<div id="adj-modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-xl border border-neutral-200 p-6 max-w-sm w-full shadow-lg">
        <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-900 mb-1" id="adj-modal-title">Penyesuaian Stok</h3>
        <p class="text-xs text-neutral-500 mb-4" id="adj-current-stock"></p>

        <form method="POST" action="stock.php" class="space-y-3">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="adjust_stock">
            <input type="hidden" name="product_id" id="adj-prod-id">

            <div>
                <label class="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">Tipe Penyesuaian</label>
                <select name="adj_type" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white">
                    <option value="ADJUSTMENT">Stock Opname / Selisih Fisik</option>
                    <option value="RETURN">Retur Pelanggan (Masuk)</option>
                    <option value="VOID">Koreksi Kerusakan / Rusak</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">Perubahan Jumlah (+ / -)</label>
                <input type="number" name="quantity_diff" required placeholder="Contoh: +5 atau -2" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg font-bold">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">Catatan Alasan</label>
                <input type="text" name="note" required placeholder="e.g. Hasil opname bulanan" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg">
            </div>

            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="closeAdjustModal()" class="btn btn-white text-xs">Batal</button>
                <button type="submit" class="btn btn-black text-xs">Terapkan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAdjustModal(id, name, stock) {
    document.getElementById('adj-prod-id').value = id;
    document.getElementById('adj-modal-title').innerText = 'Sesuaikan Stok: ' + name;
    document.getElementById('adj-current-stock').innerText = 'Stok tercatat sistem saat ini: ' + stock;
    const modal = document.getElementById('adj-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeAdjustModal() {
    const modal = document.getElementById('adj-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
