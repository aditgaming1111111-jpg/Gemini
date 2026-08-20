<?php
/**
 * Edit Product & Update Prices / Master Data
 * Section 12, 54 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/activity.php';
require_once __DIR__ . '/../core/csrf.php';

require_role('WAREHOUSE');

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
    header("Location: products.php");
    exit();
}

$page_title = 'Edit Produk';
$page_heading = 'Edit Produk: ' . $product['name'];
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
    $minimum_stock = (int)($_POST['minimum_stock'] ?? 0);
    $unit = trim($_POST['unit'] ?? 'pcs');
    $status = in_array($_POST['status'] ?? '', ['ACTIVE', 'INACTIVE']) ? $_POST['status'] : 'ACTIVE';

    if (empty($sku) || empty($name) || empty($category_id) || $selling_price < 0) {
        $error = 'Harap lengkapi semua bidang wajib dengan data yang valid.';
    } else {
        // Check price modification log
        $price_changed = ($product['selling_price'] != $selling_price || $product['cost_price'] != $cost_price);

        $update = $pdo->prepare("
            UPDATE products 
            SET sku = :sku, barcode = :bc, name = :name, category_id = :cat, supplier_id = :sup,
                cost_price = :cost, selling_price = :sell, minimum_stock = :min_stock, unit = :unit,
                status = :status
            WHERE id = :id
        ");
        $update->execute([
            ':sku'       => $sku,
            ':bc'        => $barcode,
            ':name'      => $name,
            ':cat'       => $category_id,
            ':sup'       => $supplier_id,
            ':cost'      => $cost_price,
            ':sell'      => $selling_price,
            ':min_stock' => $minimum_stock,
            ':unit'      => $unit,
            ':status'    => $status,
            ':id'        => $id
        ]);

        if ($price_changed) {
            log_activity(
                $_SESSION['user_id'],
                $_SESSION['role'],
                'PRICE_CHANGE',
                'WAREHOUSE',
                "Perubahan harga produk {$sku}: Jual (Rp {$product['selling_price']} -> Rp {$selling_price}), Modal (Rp {$product['cost_price']} -> Rp {$cost_price})"
            );
        } else {
            log_activity(
                $_SESSION['user_id'],
                $_SESSION['role'],
                'UPDATE_PRODUCT',
                'WAREHOUSE',
                "Memperbarui data produk {$sku} - {$name}"
            );
        }

        $_SESSION['flash_success'] = "Data produk {$name} berhasil diperbarui.";
        header("Location: products.php");
        exit();
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-2xl mx-auto bg-white border border-neutral-200 rounded-xl p-6 shadow-xs">
    <div class="mb-6 flex items-center justify-between">
        <h3 class="text-sm font-bold text-neutral-900">Formulir Edit Produk</h3>
        <a href="products.php" class="text-xs text-neutral-500 hover:text-neutral-900">&larr; Kembali</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="mb-4 p-3 text-xs text-red-700 bg-red-50 border border-red-200 rounded-lg">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="product-edit.php?id=<?php echo $product['id']; ?>" class="space-y-4">
        <?php echo csrf_field(); ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">SKU Produk *</label>
                <input type="text" name="sku" value="<?php echo htmlspecialchars($product['sku']); ?>" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900 font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Barcode</label>
                <input type="text" name="barcode" value="<?php echo htmlspecialchars($product['barcode'] ?? ''); ?>" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900 font-mono">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Nama Barang *</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Kategori *</label>
                <select name="category_id" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo $product['category_id'] == $c['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Supplier Utama</label>
                <select name="supplier_id" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white">
                    <option value="">Pilih Supplier</option>
                    <?php foreach ($suppliers as $s): ?>
                        <option value="<?php echo $s['id']; ?>" <?php echo $product['supplier_id'] == $s['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($s['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Harga Modal (Rp)</label>
                <input type="number" step="0.01" name="cost_price" value="<?php echo $product['cost_price']; ?>" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Harga Jual (Rp) *</label>
                <input type="number" step="0.01" name="selling_price" value="<?php echo $product['selling_price']; ?>" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg font-semibold">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Stok Saat Ini (Read-Only)</label>
                <input type="text" value="<?php echo $product['stock']; ?> <?php echo htmlspecialchars($product['unit']); ?>" disabled class="w-full px-3 py-2 text-xs border border-neutral-200 bg-neutral-50 rounded-lg font-bold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Batas Min. Stok</label>
                <input type="number" name="minimum_stock" value="<?php echo $product['minimum_stock']; ?>" min="0" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Satuan</label>
                <input type="text" name="unit" value="<?php echo htmlspecialchars($product['unit']); ?>" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Status Produk</label>
            <select name="status" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white">
                <option value="ACTIVE" <?php echo $product['status'] === 'ACTIVE' ? 'selected' : ''; ?>>ACTIVE (Tampil di POS)</option>
                <option value="INACTIVE" <?php echo $product['status'] === 'INACTIVE' ? 'selected' : ''; ?>>INACTIVE (Disembunyikan dari POS / Soft Deleted)</option>
            </select>
        </div>

        <div class="pt-4 flex justify-end gap-2">
            <a href="products.php" class="btn btn-white">Batal</a>
            <button type="submit" class="btn btn-black">Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
