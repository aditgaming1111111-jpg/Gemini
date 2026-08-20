<?php
/**
 * Warehouse Personal Activity Log
 * Section 20, 56 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';

require_role('WAREHOUSE');

$user = current_user();
$page_title = 'Aktivitas Gudang';
$page_heading = 'Log Aktivitas Gudang Saya';

$stmt = $pdo->prepare("
    SELECT * FROM activity_logs 
    WHERE user_id = :uid 
    ORDER BY created_at DESC 
    LIMIT 50
");
$stmt->execute([':uid' => $user['id']]);
$logs = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Aksi</th>
                <th>Modul</th>
                <th>Deskripsi Aktivitas</th>
                <th>IP Address</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($logs)): ?>
                <tr><td colspan="5" class="text-center py-8 text-neutral-400">Belum ada aktivitas tercatat.</td></tr>
            <?php else: ?>
                <?php foreach ($logs as $l): ?>
                    <tr>
                        <td class="font-mono text-neutral-500 text-[11px]"><?php echo date('d-m-Y H:i:s', strtotime($l['created_at'])); ?></td>
                        <td class="font-semibold text-neutral-800"><?php echo htmlspecialchars($l['action']); ?></td>
                        <td><span class="font-mono text-[11px] text-neutral-600"><?php echo htmlspecialchars($l['module']); ?></span></td>
                        <td class="text-neutral-700"><?php echo htmlspecialchars($l['description']); ?></td>
                        <td class="font-mono text-neutral-400 text-[11px]"><?php echo htmlspecialchars($l['ip_address']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
