<?php
/**
 * Admin Activity Logs & Audit Trail Viewer
 * Section 17, 18, 56 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';

require_role('ADMIN');

$page_title = 'Activity Log';
$page_heading = 'Audit Trail & Activity Log';

// Filter inputs
$filter_user = $_GET['user_id'] ?? '';
$filter_role = $_GET['role'] ?? '';
$filter_module = $_GET['module'] ?? '';

$sql = "
    SELECT a.*, u.username, u.full_name 
    FROM activity_logs a 
    LEFT JOIN users u ON a.user_id = u.id 
    WHERE 1=1
";
$params = [];

if (!empty($filter_user)) {
    $sql .= " AND a.user_id = :uid";
    $params[':uid'] = $filter_user;
}
if (!empty($filter_role)) {
    $sql .= " AND a.role = :role";
    $params[':role'] = $filter_role;
}
if (!empty($filter_module)) {
    $sql .= " AND a.module = :mod";
    $params[':mod'] = $filter_module;
}

$sql .= " ORDER BY a.created_at DESC LIMIT 100";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

// Users for filter dropdown
$usersList = $pdo->query("SELECT id, username, full_name FROM users ORDER BY username ASC")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<!-- Filter Bar -->
<div class="card mb-6">
    <form method="GET" action="activity-logs.php" class="flex flex-wrap items-end gap-3 text-xs">
        <div>
            <label class="block font-semibold text-neutral-600 mb-1">Pengguna</label>
            <select name="user_id" class="px-3 py-2 border border-neutral-300 rounded-lg bg-white">
                <option value="">Semua Pengguna</option>
                <?php foreach ($usersList as $u): ?>
                    <option value="<?php echo $u['id']; ?>" <?php echo $filter_user == $u['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($u['username']); ?> (<?php echo htmlspecialchars($u['full_name']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block font-semibold text-neutral-600 mb-1">Role</label>
            <select name="role" class="px-3 py-2 border border-neutral-300 rounded-lg bg-white">
                <option value="">Semua Role</option>
                <option value="ADMIN" <?php echo $filter_role === 'ADMIN' ? 'selected' : ''; ?>>ADMIN</option>
                <option value="CASHIER" <?php echo $filter_role === 'CASHIER' ? 'selected' : ''; ?>>CASHIER</option>
                <option value="WAREHOUSE" <?php echo $filter_role === 'WAREHOUSE' ? 'selected' : ''; ?>>WAREHOUSE</option>
            </select>
        </div>

        <div>
            <label class="block font-semibold text-neutral-600 mb-1">Modul</label>
            <select name="module" class="px-3 py-2 border border-neutral-300 rounded-lg bg-white">
                <option value="">Semua Modul</option>
                <option value="AUTH" <?php echo $filter_module === 'AUTH' ? 'selected' : ''; ?>>AUTH & LOGIN</option>
                <option value="POS" <?php echo $filter_module === 'POS' ? 'selected' : ''; ?>>POS & TRANSAKSI</option>
                <option value="WAREHOUSE" <?php echo $filter_module === 'WAREHOUSE' ? 'selected' : ''; ?>>GUDANG & STOK</option>
                <option value="USER_MANAGEMENT" <?php echo $filter_module === 'USER_MANAGEMENT' ? 'selected' : ''; ?>>USER MANAGEMENT</option>
                <option value="SECURITY" <?php echo $filter_module === 'SECURITY' ? 'selected' : ''; ?>>SECURITY</option>
            </select>
        </div>

        <button type="submit" class="btn btn-black !py-2">Filter Log</button>
        <a href="activity-logs.php" class="btn btn-white !py-2">Reset</a>
    </form>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Pengguna</th>
                <th>Role</th>
                <th>Modul</th>
                <th>Aksi</th>
                <th>Deskripsi Aktivitas</th>
                <th>IP Address</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($logs)): ?>
                <tr><td colspan="7" class="text-center py-8 text-neutral-400">Tidak ada log aktivitas tercatat.</td></tr>
            <?php else: ?>
                <?php foreach ($logs as $l): ?>
                    <tr>
                        <td class="font-mono text-neutral-500 text-[11px]"><?php echo date('d-m-Y H:i:s', strtotime($l['created_at'])); ?></td>
                        <td class="font-medium text-neutral-900"><?php echo htmlspecialchars($l['username'] ?? 'System / Anonymous'); ?></td>
                        <td><span class="badge badge-neutral"><?php echo htmlspecialchars($l['role'] ?? '-'); ?></span></td>
                        <td><span class="font-mono text-[11px] text-neutral-600"><?php echo htmlspecialchars($l['module']); ?></span></td>
                        <td class="font-semibold text-neutral-800"><?php echo htmlspecialchars($l['action']); ?></td>
                        <td class="text-neutral-700 max-w-xs truncate"><?php echo htmlspecialchars($l['description'] ?? ''); ?></td>
                        <td class="font-mono text-neutral-400 text-[11px]"><?php echo htmlspecialchars($l['ip_address'] ?? '127.0.0.1'); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
