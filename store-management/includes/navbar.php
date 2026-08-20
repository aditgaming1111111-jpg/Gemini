<?php
/**
 * Shared Navbar Template
 */
$user = current_user();
?>
<header class="h-16 border-b border-neutral-200 bg-white flex items-center justify-between px-6 sticky top-0 z-20">
    <div class="flex items-center gap-3">
        <?php if ($user && $user['role'] === 'CASHIER'): ?>
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-lg bg-neutral-900 text-white flex items-center justify-center text-xs font-bold">POS</span>
                <span class="text-sm font-semibold tracking-tight">STORE POS</span>
            </div>
        <?php else: ?>
            <h2 class="text-sm font-semibold text-neutral-900 tracking-tight"><?php echo htmlspecialchars($page_heading ?? 'Dashboard'); ?></h2>
        <?php endif; ?>
    </div>

    <div class="flex items-center gap-4">
        <?php if ($user): ?>
            <div class="text-right hidden sm:block">
                <p class="text-xs font-medium text-neutral-900"><?php echo htmlspecialchars($user['full_name']); ?></p>
                <p class="text-[10px] uppercase tracking-wider text-neutral-400 font-semibold"><?php echo htmlspecialchars($user['role']); ?></p>
            </div>
            
            <div class="h-4 w-px bg-neutral-200"></div>

            <a href="<?php echo APP_URL; ?>/logout.php" class="inline-flex items-center gap-1.5 text-xs text-neutral-600 hover:text-neutral-900 font-medium px-2.5 py-1.5 rounded-md hover:bg-neutral-100 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span>Keluar</span>
            </a>
        <?php endif; ?>
    </div>
</header>
