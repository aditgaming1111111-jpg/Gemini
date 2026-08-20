<?php
/**
 * Warehouse Product Management
 * Section 11, 12, 54 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/activity.php';
require_once __DIR__ . '/../core/csrf.php';

require_role('WAREHOUSE');

$page_title = 'Kelola Barang';
$page_heading = 'Manajemen Produk & Barang';

// Soft-delete / Toggle Status Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_status') {
    validate_csrf_token();
    $prod_id = (int)($_POST['product_id'] ?? 0);

    $stmt = $pdo->prepare("SELECT id, name, sku, status FROM products WHERE id = :id");
    $stmt->execute([':id' => $prod_id]);
    $prod = $stmt->fetch();

    if ($prod) {
        $new_status = ($prod['status'] === 'ACTIVE') ? 'INACTIVE' : 'ACTIVE';
        $update = $pdo->prepare("UPDATE products SET status = :status WHERE id = :id");
        $update->execute([':status' => $new_status, ':id' => $prod_id]);

        log_activity(
            $_SESSION['user_id'],
            $_SESSION['role'],
            'TOGGLE_PRODUCT_STATUS',
            'WAREHOUSE',
            "Mengubah status produk {$prod['sku']} ({$prod['name']}) menjadi {$new_status}."
        );
        $_SESSION['flash_success'] = "Status produk {$prod['name']} diubah menjadi {$new_status}.";
    }
    header("Location: products.php");
    exit();
}

// Fetch products with Category & Supplier
$stmt = $pdo->query("
    SELECT p.*, c.name as category_name, s.name as supplier_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    LEFT JOIN suppliers s ON p.supplier_id = s.id 
    ORDER BY p.id DESC
");
$products = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <p class="text-xs text-neutral-500">Katalog master barang, harga modal, harga jual, dan persediaan stok.</p>
    <a href="product-create.php" class="btn btn-black flex items-center gap-1.5 shadow-xs">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        <span>Tambah Produk Baru</span>
    </a>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>SKU / Barcode</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Supplier</th>
                <th class="text-right">Harga Modal</th>
                <th class="text-right">Harga Jual</th>
                <th class="text-right">Stok</th>
                <th>Status</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr><td colspan="9" class="text-center py-8 text-neutral-400">Belum ada data barang.</td></tr>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <div class="font-mono font-bold text-neutral-900"><?php echo htmlspecialchars($p['sku']); ?></div>
                            <div class="font-mono text-[10px] text-neutral-400"><?php echo htmlspecialchars($p['barcode'] ?? '-'); ?></div>
                        </td>
                        <td class="font-medium text-neutral-900"><?php echo htmlspecialchars($p['name']); ?></td>
                        <td><?php echo htmlspecialchars($p['category_name'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($p['supplier_name'] ?? '-'); ?></td>
                        <td class="text-right text-neutral-500">Rp <?php echo number_format($p['cost_price'], 0, ',', '.'); ?></td>
                        <td class="text-right font-semibold text-neutral-900">Rp <?php echo number_format($p['selling_price'], 0, ',', '.'); ?></td>
                        <td class="text-right">
                            <span class="badge <?php echo $p['stock'] <= $p['minimum_stock'] ? 'badge-warning' : 'badge-neutral'; ?>">
                                <?php echo $p['stock']; ?> <?php echo htmlspecialchars($p['unit']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?php echo $p['status'] === 'ACTIVE' ? 'badge-active' : 'badge-inactive'; ?>">
                                <?php echo $p['status']; ?>
                            </span>
                        </td>
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="product-edit.php?id=<?php echo $p['id']; ?>" class="btn btn-white !py-1 !px-2 text-[11px]">Edit</a>
                                <form method="POST" action="products.php" onsubmit="return confirm('Ubah status produk ini?');" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                    <button type="submit" class="btn btn-white !py-1 !px-2 text-[11px] <?php echo $p['status'] === 'ACTIVE' ? 'hover:!text-red-600' : 'hover:!text-emerald-600'; ?>">
                                        <?php echo $p['status'] === 'ACTIVE' ? 'Nonaktifkan' : 'Aktifkan'; ?>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
