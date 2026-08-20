<?php
/**
 * 404 Not Found Page
 */
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan</title>
    <link rel="stylesheet" href="<?php echo APP_URL ?? ''; ?>/assets/css/style.css">
</head>
<body class="bg-surface text-neutral-900 min-h-screen flex items-center justify-center p-4 antialiased">
<div class="w-full max-w-md bg-white border border-neutral-200 rounded-xl p-8 shadow-sm text-center">
    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-neutral-100 text-neutral-600 mb-4">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
    </div>
    <h1 class="text-2xl font-bold tracking-tight text-neutral-900">404 NOT FOUND</h1>
    <p class="text-xs text-neutral-500 mt-2 leading-relaxed">
        Halaman yang Anda tuju tidak ditemukan atau telah dipindahkan.
    </p>
    <div class="mt-6">
        <a href="<?php echo APP_URL ?? '/'; ?>" class="inline-block px-4 py-2 bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium rounded-lg transition-colors duration-150">
            Kembali ke Beranda
        </a>
    </div>
</div>
</body>
</html>
