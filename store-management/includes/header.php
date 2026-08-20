<?php
/**
 * Shared Header Template
 */
if (!defined('APP_NAME')) {
    exit('Direct access forbidden.');
}
$user = current_user();
$page_title = $page_title ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Sistem Manajemen Toko'; ?> - MINIMALIST STORE ID</title>
    
    <!-- CDN Tailwind CSS (Wajib agar styling modern muncul) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-neutral-50 text-neutral-900 min-h-screen flex flex-col antialiased">