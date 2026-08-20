<?php
/**
 * Flash Notification Helper & Component
 * Section 46 PRD
 */

if (isset($_SESSION['flash_success'])) {
    echo '<div class="mb-6 p-4 text-xs font-medium text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center justify-between shadow-xs">';
    echo '<div class="flex items-center gap-2.5"><svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>' . htmlspecialchars($_SESSION['flash_success']) . '</span></div>';
    echo '<button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800">&times;</button>';
    echo '</div>';
    unset($_SESSION['flash_success']);
}

if (isset($_SESSION['flash_error'])) {
    echo '<div class="mb-6 p-4 text-xs font-medium text-red-800 bg-red-50 border border-red-200 rounded-lg flex items-center justify-between shadow-xs">';
    echo '<div class="flex items-center gap-2.5"><svg class="w-4 h-4 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span>' . htmlspecialchars($_SESSION['flash_error']) . '</span></div>';
    echo '<button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-800">&times;</button>';
    echo '</div>';
    unset($_SESSION['flash_error']);
}
