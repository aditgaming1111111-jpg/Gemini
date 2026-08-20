<?php
/**
 * Cashier POS Screen
 * Section 4, 5, 6, 7, 43 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/csrf.php';

require_role('CASHIER');

$page_title = 'Kasir POS';
$user = current_user();

// Fetch Active Products with Stock > 0
$stmt = $pdo->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.status = 'ACTIVE' 
    ORDER BY p.name ASC
");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Point of Sale — <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/table.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/dashboard.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/responsive.css">
</head>
<body class="bg-surface text-neutral-900 font-sans antialiased min-h-screen flex flex-col">

<!-- Top Bar Minimalist (Section 5, 43 PRD) -->
<header class="h-14 border-b border-neutral-200 bg-white flex items-center justify-between px-6 sticky top-0 z-30">
    <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-neutral-900 text-white flex items-center justify-center font-bold text-xs">POS</div>
        <div>
            <h1 class="text-xs font-bold tracking-tight text-neutral-900"><?php echo STORE_NAME; ?></h1>
            <p class="text-[10px] text-neutral-400">Kasir: <strong class="text-neutral-700"><?php echo htmlspecialchars($user['full_name']); ?></strong></p>
        </div>
    </div>

    <div class="flex items-center gap-3 text-xs">
        <a href="transactions.php" class="px-3 py-1.5 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-neutral-700 font-medium">Riwayat Transaksi</a>
        <a href="activity.php" class="px-3 py-1.5 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-neutral-700 font-medium">Log Saya</a>
        <a href="<?php echo APP_URL; ?>/logout.php" class="px-3 py-1.5 bg-neutral-900 hover:bg-neutral-800 text-white rounded-lg font-medium">Keluar</a>
    </div>
</header>

<!-- POS Main Layout (Section 43 PRD) -->
<div class="p-6 flex-1 max-w-[1600px] mx-auto w-full">
    <?php include __DIR__ . '/../includes/flash.php'; ?>

    <div class="pos-grid">
        <!-- Left Side: Product Search & Grid -->
        <div class="flex flex-col h-full">
            <!-- Search & Filter Bar -->
            <div class="mb-4 flex gap-3">
                <div class="relative flex-1">
                    <input type="text" id="pos-search" placeholder="Cari nama produk, SKU, atau scan barcode..." autofocus class="w-full pl-9 pr-4 py-2.5 bg-white border border-neutral-300 rounded-xl text-xs focus:outline-none focus:border-neutral-900 transition shadow-xs">
                    <svg class="w-4 h-4 text-neutral-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="flex-1 overflow-y-auto pr-1">
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3.5" id="product-grid">
                    <?php foreach ($products as $p): ?>
                        <div class="product-item bg-white border border-neutral-200 hover:border-neutral-900 rounded-xl p-3.5 cursor-pointer transition flex flex-col justify-between shadow-xs select-none <?php echo $p['stock'] <= 0 ? 'opacity-50 cursor-not-allowed' : ''; ?>" 
                             data-name="<?php echo strtolower(htmlspecialchars($p['name'])); ?>"
                             data-sku="<?php echo strtolower(htmlspecialchars($p['sku'])); ?>"
                             data-barcode="<?php echo strtolower(htmlspecialchars($p['barcode'] ?? '')); ?>"
                             onclick='addToCart(<?php echo json_encode($p); ?>)'>
                            <div>
                                <div class="flex justify-between items-start mb-1">
                                    <span class="text-[10px] font-mono text-neutral-400"><?php echo htmlspecialchars($p['sku']); ?></span>
                                    <span class="badge <?php echo $p['stock'] <= $p['minimum_stock'] ? 'badge-warning' : 'badge-neutral'; ?> text-[9px] py-0.5">
                                        Stok: <?php echo $p['stock']; ?>
                                    </span>
                                </div>
                                <h3 class="text-xs font-semibold text-neutral-900 line-clamp-2 mb-2"><?php echo htmlspecialchars($p['name']); ?></h3>
                            </div>
                            <div class="pt-2 border-t border-neutral-100 flex justify-between items-center">
                                <span class="text-xs font-bold text-neutral-900">Rp <?php echo number_format($p['selling_price'], 0, ',', '.'); ?></span>
                                <span class="text-[10px] text-neutral-400"><?php echo htmlspecialchars($p['unit']); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Right Side: Interactive Cart & Payment (Section 6, 7 PRD) -->
        <div class="pos-cart shadow-sm">
            <div class="p-4 border-b border-neutral-200 flex justify-between items-center bg-neutral-50 rounded-t-xl">
                <h2 class="text-xs font-bold uppercase tracking-wider text-neutral-800">Keranjang Kasir</h2>
                <button type="button" onclick="cart=[]; renderCart();" class="text-[11px] text-neutral-400 hover:text-red-600 font-medium">Kosongkan</button>
            </div>

            <!-- Cart Items Scroll Area -->
            <div class="cart-items" id="cart-items-list">
                <div class="text-center py-12 text-xs text-neutral-400">Keranjang masih kosong</div>
            </div>

            <!-- Checkout Form & Payment Calculation -->
            <form method="POST" action="checkout.php" id="checkout-form" class="cart-footer space-y-3">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="cart_data" id="cart-data-input">

                <div class="space-y-1.5 text-xs text-neutral-600">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span id="pos-subtotal" class="font-medium text-neutral-900">Rp 0</span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span>Diskon (Rp)</span>
                        <input type="number" id="discount-input" name="discount" value="0" min="0" oninput="updateTotals()" class="w-24 px-2 py-1 text-right text-xs border border-neutral-300 rounded bg-white font-medium">
                    </div>

                    <div class="flex justify-between text-sm font-bold text-neutral-900 pt-2 border-t border-neutral-200">
                        <span>Total Tagihan</span>
                        <span id="pos-total" class="text-base text-neutral-900">Rp 0</span>
                    </div>

                    <div class="flex justify-between items-center pt-2">
                        <span class="font-semibold text-neutral-800">Nominal Bayar</span>
                        <input type="number" id="payment-input" name="payment" value="0" min="0" oninput="updateTotals()" required class="w-32 px-2.5 py-1.5 text-right text-sm font-bold border border-neutral-300 focus:border-neutral-900 rounded-lg bg-white">
                    </div>

                    <div class="flex justify-between text-xs text-neutral-700 font-semibold pt-1">
                        <span>Kembalian</span>
                        <span id="pos-change" class="text-emerald-700 font-bold">Rp 0</span>
                    </div>
                </div>

                <button type="submit" id="btn-process-payment" disabled class="w-full py-3 bg-neutral-900 hover:bg-neutral-800 disabled:bg-neutral-200 disabled:cursor-not-allowed text-white text-xs font-bold uppercase tracking-wider rounded-xl transition duration-150 shadow-xs cursor-pointer">
                    Bayar & Selesaikan Transaksi
                </button>
            </form>
        </div>
    </div>
</div>

<script src="<?php echo APP_URL; ?>/assets/js/pos.js"></script>
<script>
// Search Filter Script
document.getElementById('pos-search')?.addEventListener('input', function(e) {
    const q = e.target.value.toLowerCase().trim();
    const items = document.querySelectorAll('.product-item');
    items.forEach(item => {
        const name = item.getAttribute('data-name');
        const sku = item.getAttribute('data-sku');
        const barcode = item.getAttribute('data-barcode');
        if (name.includes(q) || sku.includes(q) || barcode.includes(q)) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
});

// Intercept checkout form to attach json cart data
document.getElementById('checkout-form')?.addEventListener('submit', function(e) {
    if (cart.length === 0) {
        e.preventDefault();
        alert('Keranjang belanja kosong!');
        return;
    }
    document.getElementById('cart-data-input').value = JSON.stringify(cart);
});
</script>

</body>
</html>
