<?php
/**
 * Reports Engine & Export System
 * Section 37, 38 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';

require_role('ADMIN');

$page_title = 'Laporan Sistem';
$page_heading = 'Laporan & Ekspor';

// Filter Parameters
$period = $_GET['period'] ?? 'today';
$start_date = $_GET['start_date'] ?? date('Y-m-d');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$report_type = $_GET['type'] ?? 'sales';

if ($period === 'today') {
    $start_date = date('Y-m-d');
    $end_date = date('Y-m-d');
} elseif ($period === 'week') {
    $start_date = date('Y-m-d', strtotime('-7 days'));
    $end_date = date('Y-m-d');
} elseif ($period === 'month') {
    $start_date = date('Y-m-01');
    $end_date = date('Y-m-t');
} elseif ($period === 'year') {
    $start_date = date('Y-01-01');
    $end_date = date('Y-12-31');
}

// 1. Sales Summary
$stmtSales = $pdo->prepare("
    SELECT 
        COUNT(id) as total_trx,
        COALESCE(SUM(subtotal), 0) as total_subtotal,
        COALESCE(SUM(discount), 0) as total_discount,
        COALESCE(SUM(total), 0) as total_omzet,
        COALESCE(SUM(payment), 0) as total_payment
    FROM transactions 
    WHERE DATE(created_at) BETWEEN :sd AND :ed AND status = 'PAID'
");
$stmtSales->execute([':sd' => $start_date, ':ed' => $end_date]);
$sales_summary = $stmtSales->fetch();

// 2. Sales Detailed List
$stmtSalesList = $pdo->prepare("
    SELECT t.*, u.full_name as cashier_name 
    FROM transactions t 
    JOIN users u ON t.cashier_id = u.id 
    WHERE DATE(t.created_at) BETWEEN :sd AND :ed AND t.status = 'PAID'
    ORDER BY t.created_at DESC
");
$stmtSalesList->execute([':sd' => $start_date, ':ed' => $end_date]);
$sales_list = $stmtSalesList->fetchAll();

// 3. Purchase Summary
$stmtPur = $pdo->prepare("
    SELECT 
        COUNT(id) as total_purchases,
        COALESCE(SUM(total), 0) as total_spend
    FROM purchases 
    WHERE DATE(created_at) BETWEEN :sd AND :ed AND status = 'RECEIVED'
");
$stmtPur->execute([':sd' => $start_date, ':ed' => $end_date]);
$purchase_summary = $stmtPur->fetch();

// 4. Cashier Performance
$stmtCashier = $pdo->prepare("
    SELECT u.full_name, COUNT(t.id) as total_trx, COALESCE(SUM(t.total), 0) as total_revenue
    FROM users u
    LEFT JOIN transactions t ON u.id = t.cashier_id AND DATE(t.created_at) BETWEEN :sd AND :ed AND t.status = 'PAID'
    WHERE u.role = 'CASHIER'
    GROUP BY u.id
");
$stmtCashier->execute([':sd' => $start_date, ':ed' => $end_date]);
$cashier_performance = $stmtCashier->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<!-- Filter Bar -->
<div class="card mb-6">
    <form method="GET" action="reports.php" class="flex flex-wrap items-end gap-3 text-xs">
        <div>
            <label class="block font-semibold text-neutral-600 mb-1">Jenis Laporan</label>
            <select name="type" class="px-3 py-2 border border-neutral-300 rounded-lg bg-white">
                <option value="sales" <?php echo $report_type === 'sales' ? 'selected' : ''; ?>>Laporan Penjualan</option>
                <option value="purchases" <?php echo $report_type === 'purchases' ? 'selected' : ''; ?>>Laporan Pembelian</option>
                <option value="cashier" <?php echo $report_type === 'cashier' ? 'selected' : ''; ?>>Performa Kasir</option>
            </select>
        </div>

        <div>
            <label class="block font-semibold text-neutral-600 mb-1">Periode Cepat</label>
            <select name="period" onchange="if(this.value!=='custom') this.form.submit()" class="px-3 py-2 border border-neutral-300 rounded-lg bg-white">
                <option value="today" <?php echo $period === 'today' ? 'selected' : ''; ?>>Hari Ini</option>
                <option value="week" <?php echo $period === 'week' ? 'selected' : ''; ?>>7 Hari Terakhir</option>
                <option value="month" <?php echo $period === 'month' ? 'selected' : ''; ?>>Bulan Ini</option>
                <option value="year" <?php echo $period === 'year' ? 'selected' : ''; ?>>Tahun Ini</option>
                <option value="custom" <?php echo $period === 'custom' ? 'selected' : ''; ?>>Kustom Rentang</option>
            </select>
        </div>

        <div>
            <label class="block font-semibold text-neutral-600 mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>" class="px-3 py-1.5 border border-neutral-300 rounded-lg">
        </div>

        <div>
            <label class="block font-semibold text-neutral-600 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>" class="px-3 py-1.5 border border-neutral-300 rounded-lg">
        </div>

        <button type="submit" class="btn btn-black !py-2">Terapkan Filter</button>

        <div class="ml-auto flex items-center gap-2">
            <button type="button" onclick="window.print()" class="btn btn-white flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Export PDF</span>
            </button>
            <button type="button" onclick="exportToExcel('report-data-table', 'Laporan_<?php echo $report_type; ?>_<?php echo $start_date; ?>')" class="btn btn-white flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Export Excel</span>
            </button>
        </div>
    </form>
</div>

<!-- Key Stat Summary -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="metric-card">
        <span class="metric-title">Total Transaksi</span>
        <span class="metric-value"><?php echo number_format($sales_summary['total_trx']); ?></span>
    </div>
    <div class="metric-card">
        <span class="metric-title">Total Omzet Penjualan</span>
        <span class="metric-value text-base md:text-lg">Rp <?php echo number_format($sales_summary['total_omzet'], 0, ',', '.'); ?></span>
    </div>
    <div class="metric-card">
        <span class="metric-title">Total Diskon Diberikan</span>
        <span class="metric-value text-base md:text-lg">Rp <?php echo number_format($sales_summary['total_discount'], 0, ',', '.'); ?></span>
    </div>
    <div class="metric-card">
        <span class="metric-title">Total Biaya Pembelian</span>
        <span class="metric-value text-base md:text-lg">Rp <?php echo number_format($purchase_summary['total_spend'], 0, ',', '.'); ?></span>
    </div>
</div>

<!-- Report Table -->
<div class="table-container" id="report-printable-area">
    <table class="data-table" id="report-data-table">
        <thead>
            <tr>
                <th>No Invoice</th>
                <th>Tanggal & Waktu</th>
                <th>Kasir</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">Diskon</th>
                <th class="text-right">Total Akhir</th>
                <th class="text-right">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($sales_list)): ?>
                <tr><td colspan="7" class="text-center py-8 text-neutral-400">Tidak ada transaksi pada periode <?php echo $start_date; ?> s/d <?php echo $end_date; ?>.</td></tr>
            <?php else: ?>
                <?php foreach ($sales_list as $s): ?>
                    <tr>
                        <td class="font-mono font-semibold"><?php echo htmlspecialchars($s['invoice_number']); ?></td>
                        <td class="text-neutral-500"><?php echo date('d M Y, H:i', strtotime($s['created_at'])); ?></td>
                        <td><?php echo htmlspecialchars($s['cashier_name']); ?></td>
                        <td class="text-right">Rp <?php echo number_format($s['subtotal'], 0, ',', '.'); ?></td>
                        <td class="text-right text-red-600">- Rp <?php echo number_format($s['discount'], 0, ',', '.'); ?></td>
                        <td class="text-right font-bold">Rp <?php echo number_format($s['total'], 0, ',', '.'); ?></td>
                        <td class="text-right"><span class="badge badge-active"><?php echo $s['status']; ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function exportToExcel(tableId, filename) {
    let table = document.getElementById(tableId);
    let html = table.outerHTML;
    let url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
    let downloadLink = document.createElement("a");
    document.body.appendChild(downloadLink);
    downloadLink.href = url;
    downloadLink.download = filename + '.xls';
    downloadLink.click();
    document.body.removeChild(downloadLink);
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
