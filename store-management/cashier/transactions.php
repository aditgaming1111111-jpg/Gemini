<?php
/**
 * Cashier Transactions List
 * Section 4, 19, 50 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';

require_role('CASHIER');

$user = current_user();
$page_title = 'Riwayat Transaksi Saya';

$stmt = $pdo->prepare("
    SELECT * FROM transactions 
    WHERE cashier_id = :cid 
    ORDER BY created_at DESC 
    LIMIT 50
");
$stmt->execute([':cid' => $user['id']]);
$transactions = $stmt->fetchAll();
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
            <h1 class="text-base font-bold text-neutral-900">Riwayat Transaksi Kasir</h1>
            <p class="text-xs text-neutral-500">Daftar transaksi yang diproses oleh akun Anda (<?php echo htmlspecialchars($user['full_name']); ?>).</p>
        </div>
        <a href="pos.php" class="btn btn-black flex items-center gap-1 text-xs">
            <span>&larr; Kembali ke POS</span>
        </a>
    </div>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No Invoice</th>
                    <th>Waktu Transaksi</th>
                    <th class="text-right">Subtotal</th>
                    <th class="text-right">Diskon</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr><td colspan="7" class="text-center py-8 text-neutral-400">Belum ada riwayat transaksi.</td></tr>
                <?php else: ?>
                    <?php foreach ($transactions as $t): ?>
                        <tr>
                            <td class="font-mono font-bold"><?php echo htmlspecialchars($t['invoice_number']); ?></td>
                            <td class="text-neutral-500 text-[11px]"><?php echo date('d M Y, H:i', strtotime($t['created_at'])); ?></td>
                            <td class="text-right">Rp <?php echo number_format($t['subtotal'], 0, ',', '.'); ?></td>
                            <td class="text-right text-red-600">- Rp <?php echo number_format($t['discount'], 0, ',', '.'); ?></td>
                            <td class="text-right font-semibold">Rp <?php echo number_format($t['total'], 0, ',', '.'); ?></td>
                            <td class="text-right"><span class="badge badge-active"><?php echo $t['status']; ?></span></td>
                            <td class="text-right">
                                <a href="invoice.php?id=<?php echo $t['id']; ?>" class="btn btn-white !py-1 !px-2 text-[11px]">Lihat Struk</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
