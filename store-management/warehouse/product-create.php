<?php
/**
 * Create Product
 * Section 12, 16 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/activity.php';
require_once __DIR__ . '/../core/csrf.php';

require_role('WAREHOUSE');

$page_title = 'Tambah Barang';
$page_heading = 'Tambah Master Barang';
$error = '';

$categories = $pdo->query("SELECT id, name FROM categories WHERE status = 'ACTIVE' ORDER BY name ASC")->fetchAll();
$suppliers = $pdo->query("SELECT id, name FROM suppliers WHERE status = 'ACTIVE' ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validate_csrf_token();

    $sku = trim($_POST['sku'] ?? '');
    $barcode = trim($_POST['barcode'] ?? '') ?: null;
    $name = trim($_POST['name'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $supplier_id = !empty($_POST['supplier_id']) ? (int)$_POST['supplier_id'] : null;
    $cost_price = (float)($_POST['cost_price'] ?? 0);
    $selling_price = (float)($_POST['selling_price'] ?? 0);
    $initial_stock = (int)($_POST['stock'] ?? 0);
    $minimum_stock = (int)($_POST['minimum_stock'] ?? 0);
    $unit = trim($_POST['unit'] ?? 'pcs');

    if (empty($sku) || empty($name) || empty($category_id) || $selling_price < 0 || $initial_stock < 0) {
        $error = 'Harap lengkapi semua bidang wajib dengan data yang valid.';
    } else {
        // Check SKU uniqueness
        $stmt = $pdo->prepare("SELECT id FROM products WHERE sku = :sku");
        $stmt->execute([':sku' => $sku]);
        if ($stmt->fetch()) {
            $error = "SKU '{$sku}' sudah digunakan oleh produk lain.";
        } else {
            $insert = $pdo->prepare("
                INSERT INTO products (sku, barcode, name, category_id, supplier_id, cost_price, selling_price, stock, minimum_stock, unit, status, created_at)
                VALUES (:sku, :bc, :name, :cat, :sup, :cost, :sell, :stock, :min_stock, :unit, 'ACTIVE', NOW())
            ");
            $insert->execute([
                ':sku'       => $sku,
                ':bc'        => $barcode,
                ':name'      => $name,
                ':cat'       => $category_id,
                ':sup'       => $supplier_id,
                ':cost'      => $cost_price,
                ':sell'      => $selling_price,
                ':stock'     => $initial_stock,
                ':min_stock' => $minimum_stock,
                ':unit'      => $unit
            ]);
            $new_prod_id = $pdo->lastInsertId();

            if ($initial_stock > 0) {
                log_stock_movement($new_prod_id, $_SESSION['user_id'], 'PURCHASE', $initial_stock, 0, $initial_stock, 'INIT-STOCK', 'Stok awal produk saat pembuatan master');
            }

            log_activity(
                $_SESSION['user_id'],
                $_SESSION['role'],
                'CREATE_PRODUCT',
                'WAREHOUSE',
                "Menambahkan produk baru: {$sku} - {$name} (Stok awal: {$initial_stock})"
            );

            $_SESSION['flash_success'] = "Produk {$name} berhasil ditambahkan.";
            header("Location: products.php");
            exit();
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-2xl mx-auto bg-white border border-neutral-200 rounded-xl p-6 shadow-xs">
    <div class="mb-6 flex items-center justify-between">
        <h3 class="text-sm font-bold text-neutral-900">Formulir Tambah Produk</h3>
        <a href="products.php" class="text-xs text-neutral-500 hover:text-neutral-900">&larr; Kembali</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="mb-4 p-3 text-xs text-red-700 bg-red-50 border border-red-200 rounded-lg">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="product-create.php" class="space-y-4">
        <?php echo csrf_field(); ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">SKU Produk *</label>
                <input type="text" name="sku" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900 font-mono" placeholder="e.g. SKU-101">
            </div>
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Barcode (EAN/UPC)</label>
                <input type="text" name="barcode" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900 font-mono" placeholder="e.g. 899123456789">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Nama Barang *</label>
            <input type="text" name="name" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900" placeholder="e.g. Sepatu Sneakers Canvas Hitam 42">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Kategori *</label>
                <select name="category_id" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white">
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Supplier Utama</label>
                <select name="supplier_id" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white">
                    <option value="">Pilih Supplier (Opsional)</option>
                    <?php foreach ($suppliers as $s): ?>
                        <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Harga Modal (Rp)</label>
                <input type="number" step="0.01" name="cost_price" value="0" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Harga Jual (Rp) *</label>
                <input type="number" step="0.01" name="selling_price" value="0" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg font-semibold">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Stok Awal</label>
                <input type="number" name="stock" value="0" min="0" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Batas Min. Stok</label>
                <input type="number" name="minimum_stock" value="5" min="0" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Satuan</label>
                <input type="text" name="unit" value="pcs" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg">
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-2">
            <a href="products.php" class="btn btn-white">Batal</a>
            <button type="submit" class="btn btn-black">Simpan Barang</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
