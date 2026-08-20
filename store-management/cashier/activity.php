<?php
/**
 * Cashier Personal Activity Log
 * Section 19, 56 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';

require_role('CASHIER');

$user = current_user();
$page_title = 'Aktivitas Saya';

$stmt = $pdo->prepare("
    SELECT * FROM activity_logs 
    WHERE user_id = :uid 
    ORDER BY created_at DESC 
    LIMIT 50
");
$stmt->execute([':uid' => $user['id']]);
$logs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> — <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/table.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/dashboard.css">
</head>
<body class="bg-surface text-neutral-900 font-sans antialiased min-h-screen flex flex-col p-6">

<div class="max-w-4xl mx-auto w-full">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-base font-bold text-neutral-900">Aktivitas Saya (Kasir)</h1>
            <p class="text-xs text-neutral-500">Histori aktivitas Anda yang dicatat oleh sistem audit.</p>
        </div>
        <a href="pos.php" class="btn btn-black flex items-center gap-1 text-xs">
            <span>&larr; Kembali ke POS</span>
        </a>
    </div>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Aksi</th>
                    <th>Deskripsi</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr><td colspan="4" class="text-center py-8 text-neutral-400">Belum ada aktivitas tercatat.</td></tr>
                <?php else: ?>
                    <?php foreach ($logs as $l): ?>
                        <tr>
                            <td class="font-mono text-neutral-500 text-[11px]"><?php echo date('d-m-Y H:i:s', strtotime($l['created_at'])); ?></td>
                            <td class="font-semibold text-neutral-800"><?php echo htmlspecialchars($l['action']); ?></td>
                            <td class="text-neutral-700"><?php echo htmlspecialchars($l['description']); ?></td>
                            <td class="font-mono text-neutral-400 text-[11px]"><?php echo htmlspecialchars($l['ip_address']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
