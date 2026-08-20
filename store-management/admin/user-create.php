<?php
/**
 * Create User
 * Section 21, 22 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/activity.php';
require_once __DIR__ . '/../core/csrf.php';

require_role('ADMIN');

$page_title = 'Tambah User';
$page_heading = 'Tambah User Baru';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validate_csrf_token();
    
    $username = trim($_POST['username'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $role = strtoupper(trim($_POST['role'] ?? ''));

    if (empty($username) || empty($full_name) || empty($password) || empty($role)) {
        $error = 'Semua bidang wajib diisi.';
    } elseif (!in_array($role, ['ADMIN', 'CASHIER', 'WAREHOUSE'])) {
        $error = 'Role yang dipilih tidak valid.';
    } else {
        // Check existing username
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :u");
        $stmt->execute([':u' => $username]);
        if ($stmt->fetch()) {
            $error = "Username '{$username}' sudah digunakan.";
        } else {
            // Hash password safely
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("
                INSERT INTO users (username, full_name, password, role, status, created_at)
                VALUES (:u, :fn, :p, :r, 'ACTIVE', NOW())
            ");
            $insert->execute([
                ':u'  => $username,
                ':fn' => $full_name,
                ':p'  => $hashed,
                ':r'  => $role
            ]);

            log_activity(
                $_SESSION['user_id'],
                $_SESSION['role'],
                'CREATE_USER',
                'USER_MANAGEMENT',
                "Menambahkan user baru: {$username} ({$role})"
            );

            $_SESSION['flash_success'] = "User {$username} berhasil dibuat.";
            header("Location: users.php");
            exit();
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-lg mx-auto bg-white border border-neutral-200 rounded-xl p-6 shadow-xs">
    <div class="mb-6 flex items-center justify-between">
        <h3 class="text-sm font-bold text-neutral-900">Form Pembuatan Pengguna</h3>
        <a href="users.php" class="text-xs text-neutral-500 hover:text-neutral-900">&larr; Kembali</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="mb-4 p-3 text-xs text-red-700 bg-red-50 border border-red-200 rounded-lg">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="user-create.php" class="space-y-4">
        <?php echo csrf_field(); ?>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Username</label>
            <input type="text" name="username" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900" placeholder="e.g. kasir_pagi">
        </div>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
            <input type="text" name="full_name" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900" placeholder="e.g. Budi Santoso">
        </div>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Role / Hak Akses</label>
            <select name="role" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900 bg-white">
                <option value="CASHIER">KASIR (Point of Sale)</option>
                <option value="WAREHOUSE">GUDANG (Barang, Stok, Pembelian)</option>
                <option value="ADMIN">ADMINISTRATOR (Full Master & Reports)</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Password</label>
            <input type="password" name="password" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900" placeholder="Minimal 6 karakter">
        </div>

        <div class="pt-4 flex justify-end gap-2">
            <a href="users.php" class="btn btn-white">Batal</a>
            <button type="submit" class="btn btn-black">Simpan Pengguna</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
