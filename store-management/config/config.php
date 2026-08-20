<?php
// Aktifkan laporan error agar muncul teks error spesifik di browser
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('APP_NAME', 'Sistem Manajemen Toko');
define('APP_URL', 'http://localhost/store-management');
define('SYSTEM_ADMIN_ID', 1);
define('STORE_NAME', 'MINIMALIST STORE ID');
define('STORE_ADDRESS', 'Jl. Braga No. 108, Bandung');
define('STORE_PHONE', '0812-3456-7890');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}