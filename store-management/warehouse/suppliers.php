<?php
/**
 * Supplier Management
 * Section 14 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/activity.php';
require_once __DIR__ . '/../core/csrf.php';

require_role('WAREHOUSE');

$page_title = 'Supplier';
$page_heading = 'Kelola Pemasok / Supplier';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    validate_csrf_token();
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (empty($name)) {
        $error = 'Nama supplier wajib diisi.';
    } else {
        $insert = $pdo->prepare("
            INSERT INTO suppliers (name, phone, email, address, status, created_at)
            VALUES (:n, :p, :e, :a, 'ACTIVE', NOW())
        ");
        $insert->execute([
            ':n' => $name,
            ':p' => $phone,
            ':e' => $email,
            ':a' => $address
        ]);

        log_activity(
            $_SESSION['user_id'],
            $_SESSION['role'],
            'CREATE_SUPPLIER',
            'WAREHOUSE',
            "Menambahkan supplier baru: {$name}"
        );

        $_SESSION['flash_success'] = "Supplier {$name} berhasil didaftarkan.";
        header("Location: suppliers.php");
        exit();
    }
}

$suppliers = $pdo->query("SELECT * FROM suppliers ORDER BY id DESC")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<?php if (!empty($error)): ?>
    <div class="mb-4 p-3 text-xs text-red-700 bg-red-50 border border-red-200 rounded-lg">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="card h-fit">
        <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-800 mb-4">Tambah Supplier Baru</h3>
        <form method="POST" action="suppliers.php" class="space-y-4">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="add">

            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Nama Supplier *</label>
                <input type="text" name="name" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900">
            </div>

            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">No. Telepon / WhatsApp</label>
                <input type="text" name="phone" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900">
            </div>

            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Email</label>
                <input type="email" name="email" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900">
            </div>

            <div>
                <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Alamat Kantor / Gudang</label>
                <textarea name="address" rows="3" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900"></textarea>
            </div>

            <button type="submit" class="w-full btn btn-black">Daftarkan Supplier</button>
        </form>
    </div>

    <div class="lg:col-span-2">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Supplier</th>
                        <th>Kontak</th>
                        <th>Alamat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($suppliers)): ?>
                        <tr><td colspan="4" class="text-center py-8 text-neutral-400">Belum ada data supplier.</td></tr>
                    <?php else: ?>
                        <?php foreach ($suppliers as $s): ?>
                            <tr>
                                <td>
                                    <div class="font-semibold text-neutral-900"><?php echo htmlspecialchars($s['name']); ?></div>
                                    <div class="text-[10px] text-neutral-400 font-mono">ID: #<?php echo $s['id']; ?></div>
                                </td>
                                <td>
                                    <div class="text-xs"><?php echo htmlspecialchars($s['phone'] ?? '-'); ?></div>
                                    <div class="text-[11px] text-neutral-500"><?php echo htmlspecialchars($s['email'] ?? '-'); ?></div>
                                </td>
                                <td class="text-xs text-neutral-600 max-w-xs truncate"><?php echo htmlspecialchars($s['address'] ?? '-'); ?></td>
                                <td>
                                    <span class="badge <?php echo $s['status'] === 'ACTIVE' ? 'badge-active' : 'badge-inactive'; ?>">
                                        <?php echo $s['status']; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
