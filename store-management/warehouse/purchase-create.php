<?php
/**
 * Create Purchase & Automated Stock Inbound
 * Section 15, 16, 51 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/activity.php';
require_once __DIR__ . '/../core/csrf.php';

require_role('WAREHOUSE');

$page_title = 'Input Pembelian';
$page_heading = 'Form Pembelian Barang Masuk';
$error = '';

$suppliers = $pdo->query("SELECT id, name FROM suppliers WHERE status = 'ACTIVE' ORDER BY name ASC")->fetchAll();
$products = $pdo->query("SELECT id, sku, name, cost_price, stock FROM products WHERE status = 'ACTIVE' ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validate_csrf_token();

    $supplier_id = (int)($_POST['supplier_id'] ?? 0);
    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    $cost_price = (float)($_POST['cost_price'] ?? 0);
    $warehouse_id = $_SESSION['user_id'];

    if ($supplier_id <= 0 || $product_id <= 0 || $quantity <= 0 || $cost_price < 0) {
        $error = 'Harap isi seluruh data pembelian dengan benar.';
    } else {
        try {
            $pdo->beginTransaction();

            // Lock product for update
            $stmtProd = $pdo->prepare("SELECT id, sku, name, stock FROM products WHERE id = :id FOR UPDATE");
            $stmtProd->execute([':id' => $product_id]);
            $prod = $stmtProd->fetch();

            if (!$prod) {
                throw new Exception("Produk tidak valid.");
            }

            $total_cost = $quantity * $cost_price;

            // Generate Purchase Number (PUR-YYYYMMDD-XXXX)
            $today_prefix = 'PUR-' . date('Ymd') . '-';
            $stmtSeq = $pdo->prepare("SELECT COUNT(*) FROM purchases WHERE purchase_number LIKE :prefix");
            $stmtSeq->execute([':prefix' => $today_prefix . '%']);
            $seq = (int)$stmtSeq->fetchColumn() + 1;
            $purchase_number = $today_prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

            // Insert Purchase
            $stmtPur = $pdo->prepare("
                INSERT INTO purchases (purchase_number, supplier_id, warehouse_id, total, status, created_at)
                VALUES (:pn, :sup, :wh, :total, 'RECEIVED', NOW())
            ");
            $stmtPur->execute([
                ':pn'    => $purchase_number,
                ':sup'   => $supplier_id,
                ':wh'    => $warehouse_id,
                ':total' => $total_cost
            ]);
            $purchase_id = $pdo->lastInsertId();

            // Insert Purchase Details
            $stmtDet = $pdo->prepare("
                INSERT INTO purchase_details (purchase_id, product_id, quantity, cost_price, subtotal)
                VALUES (:pid, :prod_id, :qty, :cost, :subtotal)
            ");
            $stmtDet->execute([
                ':pid'      => $purchase_id,
                ':prod_id'  => $product_id,
                ':qty'      => $quantity,
                ':cost'     => $cost_price,
                ':subtotal' => $total_cost
            ]);

            // Increase Stock & Update Cost Price
            $stock_before = $prod['stock'];
            $stock_after = $stock_before + $quantity;

            $stmtUpd = $pdo->prepare("
                UPDATE products 
                SET stock = stock + :qty, cost_price = :cost 
                WHERE id = :id
            ");
            $stmtUpd->execute([
                ':qty'  => $quantity,
                ':cost' => $cost_price,
                ':id'   => $product_id
            ]);

            // Record Stock Movement (Section 15, 16 PRD)
            log_stock_movement(
                $product_id,
                $warehouse_id,
                'PURCHASE',
                $quantity,
                $stock_before,
                $stock_after,
                $purchase_number,
                "Restock barang masuk via faktur {$purchase_number}."
            );

            // Log Activity
            log_activity(
                $warehouse_id,
                'WAREHOUSE',
                'PURCHASE',
                'WAREHOUSE',
                "Gudang mencatat pembelian {$purchase_number} untuk {$prod['name']} ({$quantity} unit)"
            );

            $pdo->commit();

            $_SESSION['flash_success'] = "Pembelian {$purchase_number} berhasil dicatat. Stok {$prod['name']} bertambah dari {$stock_before} menjadi {$stock_after}.";
            header("Location: purchases.php");
            exit();

        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = 'Terjadi kegagalan pemrosesan pembelian: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-lg mx-auto bg-white border border-neutral-200 rounded-xl p-6 shadow-xs">
    <div class="mb-6 flex items-center justify-between">
        <h3 class="text-sm font-bold text-neutral-900">Formulir Pembelian Barang</h3>
        <a href="purchases.php" class="text-xs text-neutral-500 hover:text-neutral-900">&larr; Kembali</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="mb-4 p-3 text-xs text-red-700 bg-red-50 border border-red-200 rounded-lg">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="purchase-create.php" class="space-y-4">
        <?php echo csrf_field(); ?>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Pemasok / Supplier *</label>
            <select name="supplier_id" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white">
                <option value="">Pilih Supplier</option>
                <?php foreach ($suppliers as $s): ?>
                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Pilih Produk *</label>
            <select name="product_id" id="purchase-prod-select" required onchange="updateDefaultCost(this)" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white">
                <option value="">Pilih Produk yang Dibeli</option>
                <?php foreach ($products as $p): ?>
                    <option value="<?php echo $p['id']; ?>" data-cost="<?php echo $p['cost_price']; ?>">
                        <?php echo htmlspecialchars($p['sku']); ?> — <?php echo htmlspecialchars($p['name']); ?> (Stok saat ini: <?php echo $p['stock']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Jumlah Masuk (Qty) *</label>
                <input type="number" name="quantity" min="1" value="1" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg font-bold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Harga Beli Satuan (Rp) *</label>
                <input type="number" step="0.01" id="purchase-cost-input" name="cost_price" value="0" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg">
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-2">
            <a href="purchases.php" class="btn btn-white">Batal</a>
            <button type="submit" class="btn btn-black">Proses & Tambah Stok</button>
        </div>
    </form>
</div>

<script>
function updateDefaultCost(select) {
    const opt = select.options[select.selectedIndex];
    const cost = opt.getAttribute('data-cost');
    if (cost) {
        document.getElementById('purchase-cost-input').value = cost;
    }
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
