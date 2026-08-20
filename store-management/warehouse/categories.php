<?php
/**
 * Category Management with Soft Delete & Product Association Checks
 * Section 13 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/activity.php';
require_once __DIR__ . '/../core/csrf.php';

require_role('WAREHOUSE');

$page_title = 'Kategori Produk';
$page_heading = 'Kelola Kategori';
$error = '';

// Handle Add Category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    validate_csrf_token();
    $name = trim($_POST['name'] ?? '');

    if (empty($name)) {
        $error = 'Nama kategori wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE name = :name");
        $stmt->execute([':name' => $name]);
        if ($stmt->fetch()) {
            $error = "Kategori '{$name}' sudah ada.";
        } else {
            $insert = $pdo->prepare("INSERT INTO categories (name, status, created_at) VALUES (:name, 'ACTIVE', NOW())");
            $insert->execute([':name' => $name]);

            log_activity(
                $_SESSION['user_id'],
                $_SESSION['role'],
                'CREATE_CATEGORY',
                'WAREHOUSE',
                "Menambahkan kategori baru: {$name}"
            );
            $_SESSION['flash_success'] = "Kategori {$name} berhasil ditambahkan.";
            header("Location: categories.php");
            exit();
        }
    }
}

// Handle Soft Delete / Toggle Status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle') {
    validate_csrf_token();
    $cat_id = (int)($_POST['category_id'] ?? 0);

    // Section 13 PRD: Jangan menghapus kategori jika masih digunakan oleh produk. Gunakan soft delete / status inactive.
    $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = :id AND status = 'ACTIVE'");
    $stmtCheck->execute([':id' => $cat_id]);
    $active_prod_count = (int)$stmtCheck->fetchColumn();

    $stmtCat = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
    $stmtCat->execute([':id' => $cat_id]);
    $cat = $stmtCat->fetch();

    if ($cat) {
        $new_status = ($cat['status'] === 'ACTIVE') ? 'INACTIVE' : 'ACTIVE';
        
        $update = $pdo->prepare("UPDATE categories SET status = :status WHERE id = :id");
        $update->execute([':status' => $new_status, ':id' => $cat_id]);

        log_activity(
            $_SESSION['user_id'],
            $_SESSION['role'],
            'TOGGLE_CATEGORY_STATUS',
            'WAREHOUSE',
            "Mengubah status kategori {$cat['name']} menjadi {$new_status} (Memiliki {$active_prod_count} produk aktif)"
        );

        $_SESSION['flash_success'] = "Status kategori {$cat['name']} diubah menjadi {$new_status}.";
    }
    header("Location: categories.php");
    exit();
}

// Fetch categories with product counts
$stmt = $pdo->query("
    SELECT c.*, COUNT(p.id) as total_products 
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id 
    GROUP BY c.id 
    ORDER BY c.id ASC
");
$categories = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<?php if (!empty($error)): ?>
    <div class="mb-4 p-3 text-xs text-red-700 bg-red-50 border border-red-200 rounded-lg">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Add Category Card -->
    <div class="card h-fit">
        <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-800 mb-4">Tambah Kategori Baru</h3>
        <form method="POST" action="categories.php" class="space-y-4">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="add">

            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Nama Kategori</label>
                <input type="text" name="name" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900" placeholder="e.g. Aksesoris Gadget">
            </div>

            <button type="submit" class="w-full btn btn-black">Simpan Kategori</button>
        </form>
    </div>

    <!-- Category List Table -->
    <div class="lg:col-span-2">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Kategori</th>
                        <th class="text-right">Jumlah Produk</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $c): ?>
                        <tr>
                            <td class="font-mono text-neutral-400">#<?php echo $c['id']; ?></td>
                            <td class="font-semibold text-neutral-900"><?php echo htmlspecialchars($c['name']); ?></td>
                            <td class="text-right font-medium"><?php echo $c['total_products']; ?> item</td>
                            <td>
                                <span class="badge <?php echo $c['status'] === 'ACTIVE' ? 'badge-active' : 'badge-inactive'; ?>">
                                    <?php echo $c['status']; ?>
                                </span>
                            </td>
                            <td class="text-right">
                                <form method="POST" action="categories.php" onsubmit="return confirm('Ubah status kategori ini?');" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="category_id" value="<?php echo $c['id']; ?>">
                                    <button type="submit" class="btn btn-white !py-1 !px-2 text-[11px]">
                                        <?php echo $c['status'] === 'ACTIVE' ? 'Nonaktifkan' : 'Aktifkan'; ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
