<?php
/**
 * Shared Sidebar for Admin & Warehouse
 * Section 41, 42 PRD
 */
$user = current_user();
$role = $user['role'] ?? '';
$current_page = basename($_SERVER['PHP_SELF'] ?? '');
?>
<aside class="w-64 border-r border-neutral-200 bg-white flex flex-col shrink-0 min-h-screen">
    <div class="h-16 border-b border-neutral-200 flex items-center px-6 gap-2.5">
        <div class="w-7 h-7 rounded bg-neutral-900 text-white flex items-center justify-center font-bold text-xs">
            <?php echo $role === 'ADMIN' ? 'AD' : 'WH'; ?>
        </div>
        <span class="text-xs font-bold tracking-wider text-neutral-900 uppercase">
            <?php echo $role === 'ADMIN' ? 'STORE ADMIN' : 'STORE WAREHOUSE'; ?>
        </span>
    </div>

    <nav class="p-4 space-y-1 flex-1 overflow-y-auto">
        <?php if ($role === 'ADMIN'): ?>
            <!-- Admin Menu (Section 41 PRD) -->
            <a href="<?php echo APP_URL; ?>/admin/dashboard.php" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium <?php echo $current_page === 'dashboard.php' ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'; ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span>Dashboard</span>
            </a>

            <a href="<?php echo APP_URL; ?>/admin/users.php" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium <?php echo in_array($current_page, ['users.php', 'user-create.php', 'user-edit.php']) ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'; ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span>Users</span>
            </a>

            <a href="<?php echo APP_URL; ?>/admin/reports.php" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium <?php echo $current_page === 'reports.php' ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'; ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                <span>Reports</span>
            </a>

            <a href="<?php echo APP_URL; ?>/admin/activity-logs.php" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium <?php echo $current_page === 'activity-logs.php' ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'; ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Activity Log</span>
            </a>

            <a href="<?php echo APP_URL; ?>/admin/profile.php" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium <?php echo $current_page === 'profile.php' ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'; ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span>Profile</span>
            </a>

        <?php elseif ($role === 'WAREHOUSE'): ?>
            <!-- Warehouse Menu (Section 42 PRD) -->
            <a href="<?php echo APP_URL; ?>/warehouse/products.php" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium <?php echo in_array($current_page, ['products.php', 'product-create.php', 'product-edit.php']) ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'; ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <span>Barang</span>
            </a>

            <a href="<?php echo APP_URL; ?>/warehouse/categories.php" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium <?php echo $current_page === 'categories.php' ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'; ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                <span>Kategori</span>
            </a>

            <a href="<?php echo APP_URL; ?>/warehouse/suppliers.php" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium <?php echo $current_page === 'suppliers.php' ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'; ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                <span>Supplier</span>
            </a>

            <a href="<?php echo APP_URL; ?>/warehouse/purchases.php" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium <?php echo in_array($current_page, ['purchases.php', 'purchase-create.php']) ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'; ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <span>Pembelian</span>
            </a>

            <a href="<?php echo APP_URL; ?>/warehouse/stock.php" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium <?php echo $current_page === 'stock.php' ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'; ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <span>Stok</span>
            </a>

            <a href="<?php echo APP_URL; ?>/warehouse/stock-history.php" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium <?php echo $current_page === 'stock-history.php' ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'; ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Riwayat Stok</span>
            </a>

            <a href="<?php echo APP_URL; ?>/warehouse/activity.php" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium <?php echo $current_page === 'activity.php' ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'; ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Activity</span>
            </a>

            <a href="<?php echo APP_URL; ?>/warehouse/profile.php" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium <?php echo $current_page === 'profile.php' ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900'; ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span>Profile</span>
            </a>
        <?php endif; ?>
    </nav>
</aside>
