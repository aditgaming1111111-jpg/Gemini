<?php
/**
 * Invoice Viewer & Receipt Screen
 * Section 10, 50, 52 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';

require_role(['CASHIER', 'ADMIN']);

$id = (int)($_GET['id'] ?? 0);
$user = current_user();

// Fetch transaction with Cashier Info
$stmt = $pdo->prepare("
    SELECT t.*, u.full_name as cashier_name 
    FROM transactions t 
    JOIN users u ON t.cashier_id = u.id 
    WHERE t.id = :id
");
$stmt->execute([':id' => $id]);
$trx = $stmt->fetch();

if (!$trx) {
    die("Invoice tidak ditemukan.");
}

// IDOR Protection (Section 50 PRD): Cashier cannot inspect other cashiers' invoices without permission
if ($user['role'] === 'CASHIER' && $trx['cashier_id'] != $user['id']) {
    http_response_code(403);
    include __DIR__ . '/../403.php';
    exit();
}

// Fetch Transaction Details (using historical price from transaction_details.price)
$stmtDetails = $pdo->prepare("
    SELECT td.*, p.name as product_name, p.sku, p.unit 
    FROM transaction_details td 
    JOIN products p ON td.product_id = p.id 
    WHERE td.transaction_id = :id
");
$stmtDetails->execute([':id' => $id]);
$items = $stmtDetails->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran — <?php echo htmlspecialchars($trx['invoice_number']); ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/dashboard.css">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .invoice-box { border: none !important; box-shadow: none !important; width: 100% !important; max-width: 100% !important; margin: 0 !important; }
        }
    </style>
</head>
<body class="bg-surface text-neutral-900 font-sans antialiased min-h-screen flex flex-col items-center justify-center p-4">

<div class="w-full max-w-md bg-white border border-neutral-200 rounded-xl p-6 shadow-xs invoice-box" id="invoice-print-area">
    <!-- Receipt Header -->
    <div class="text-center pb-4 border-b border-neutral-200">
        <h1 class="text-sm font-bold tracking-tight text-neutral-900"><?php echo STORE_NAME; ?></h1>
        <p class="text-[11px] text-neutral-500 mt-0.5"><?php echo STORE_ADDRESS; ?></p>
        <p class="text-[11px] text-neutral-500">Telp: <?php echo STORE_PHONE; ?></p>
    </div>

    <!-- Receipt Meta -->
    <div class="py-3 border-b border-neutral-200 text-[11px] space-y-1 text-neutral-600">
        <div class="flex justify-between">
            <span>No Invoice:</span>
            <span class="font-mono font-bold text-neutral-900"><?php echo htmlspecialchars($trx['invoice_number']); ?></span>
        </div>
        <div class="flex justify-between">
            <span>Waktu:</span>
            <span><?php echo date('d/m/Y H:i:s', strtotime($trx['created_at'])); ?></span>
        </div>
        <div class="flex justify-between">
            <span>Kasir:</span>
            <span class="font-medium text-neutral-900"><?php echo htmlspecialchars($trx['cashier_name']); ?></span>
        </div>
    </div>

    <!-- Item List -->
    <div class="py-3 border-b border-neutral-200 text-xs">
        <table class="w-full">
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr class="align-top">
                        <td class="py-1">
                            <div class="font-medium text-neutral-900"><?php echo htmlspecialchars($item['product_name']); ?></div>
                            <div class="text-[10px] text-neutral-400"><?php echo $item['quantity']; ?> &times; Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                        </td>
                        <td class="py-1 text-right font-medium text-neutral-900">
                            Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Totals & Payment (Section 10 PRD) -->
    <div class="py-3 border-b border-neutral-200 text-xs space-y-1 text-neutral-600">
        <div class="flex justify-between">
            <span>Subtotal</span>
            <span>Rp <?php echo number_format($trx['subtotal'], 0, ',', '.'); ?></span>
        </div>
        <?php if ($trx['discount'] > 0): ?>
            <div class="flex justify-between text-red-600">
                <span>Diskon</span>
                <span>- Rp <?php echo number_format($trx['discount'], 0, ',', '.'); ?></span>
            </div>
        <?php endif; ?>
        <div class="flex justify-between text-sm font-bold text-neutral-900 pt-1 border-t border-neutral-100">
            <span>Total Akhir</span>
            <span>Rp <?php echo number_format($trx['total'], 0, ',', '.'); ?></span>
        </div>
        <div class="flex justify-between pt-1">
            <span>Bayar (Tunai)</span>
            <span class="font-semibold text-neutral-900">Rp <?php echo number_format($trx['payment'], 0, ',', '.'); ?></span>
        </div>
        <div class="flex justify-between">
            <span>Kembalian</span>
            <span class="font-bold text-emerald-700">Rp <?php echo number_format($trx['change_amount'], 0, ',', '.'); ?></span>
        </div>
    </div>

    <!-- Footer Note -->
    <div class="text-center pt-4 text-[10px] text-neutral-400">
        <p><?php echo STORE_FOOTER; ?></p>
    </div>
</div>

<!-- Action Controls (Section 10 PRD) -->
<div class="mt-6 flex flex-wrap gap-2.5 justify-center no-print">
    <button type="button" onclick="window.print()" class="btn btn-black flex items-center gap-1.5 shadow-xs">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
        <span>Print Struk</span>
    </button>
    <a href="pos.php" class="btn btn-white flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        <span>Transaksi Baru</span>
    </a>
    <?php if ($user['role'] === 'ADMIN'): ?>
        <a href="<?php echo APP_URL; ?>/admin/reports.php" class="btn btn-white">&larr; Kembali ke Laporan</a>
    <?php endif; ?>
</div>

</body>
</html>
