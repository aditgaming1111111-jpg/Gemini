<?php
/**
 * 403 Forbidden Page
 * Section 2, 25 PRD
 */
http_response_code(403);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak</title>
    <link rel="stylesheet" href="<?php echo APP_URL ?? ''; ?>/assets/css/style.css">
</head>
<body class="bg-surface text-neutral-900 min-h-screen flex items-center justify-center p-4 antialiased">
<div class="w-full max-w-md bg-white border border-neutral-200 rounded-xl p-8 shadow-sm text-center">
    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-red-50 text-red-600 mb-4">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
    </div>
    <h1 class="text-2xl font-bold tracking-tight text-neutral-900">403 FORBIDDEN</h1>
    <h2 class="text-sm font-semibold text-neutral-700 mt-1 uppercase tracking-wider">Akses Ditolak</h2>
    <p class="text-xs text-neutral-500 mt-3 leading-relaxed">
        Anda tidak memiliki hak akses (role permissions) untuk membuka halaman ini. Percobaan akses ini telah dicatat ke audit log keamanan server.
    </p>
    <div class="mt-6 flex justify-center gap-3">
        <a href="<?php echo APP_URL ?? '/'; ?>" class="px-4 py-2 bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium rounded-lg transition-colors duration-150">
            Kembali ke Menu Utama
        </a>
        <a href="<?php echo APP_URL ?? '/'; ?>/logout.php" class="px-4 py-2 border border-neutral-300 hover:bg-neutral-50 text-neutral-700 text-xs font-medium rounded-lg transition-colors duration-150">
            Ganti Akun
        </a>
    </div>
</div>
</body>
</html>
