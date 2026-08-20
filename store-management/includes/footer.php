<?php
/**
 * Shared Footer Template
 */
?>
            </main>
            <footer class="border-t border-neutral-200 bg-white py-4 px-6 md:px-8 text-xs text-neutral-500 flex flex-col sm:flex-row justify-between items-center gap-2">
                <span>&copy; <?php echo date('Y'); ?> <?php echo STORE_NAME; ?>. All rights reserved.</span>
                <span class="text-neutral-400">Lightweight Retail Management Engine</span>
            </footer>
        </div>
    </div>
    <script src="<?php echo APP_URL; ?>/assets/js/app.js"></script>
<!-- Inisialisasi Icon Lucide -->
    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</body>
</html>

