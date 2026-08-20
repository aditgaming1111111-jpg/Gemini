<?php
/**
 * Edit User & Password Reset
 * Section 21, 22, 55 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/activity.php';
require_once __DIR__ . '/../core/csrf.php';

require_role('ADMIN');

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION['flash_error'] = "User tidak ditemukan.";
    header("Location: users.php");
    exit();
}

$page_title = 'Edit User';
$page_heading = 'Edit User #' . $user['id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validate_csrf_token();
    
    $full_name = trim($_POST['full_name'] ?? '');
    $role = strtoupper(trim($_POST['role'] ?? ''));
    $status = strtoupper(trim($_POST['status'] ?? ''));
    $new_password = (string)($_POST['new_password'] ?? '');

    // Prevent changing Admin 1 role or status
    if ($user['id'] === SYSTEM_ADMIN_ID) {
        $role = 'ADMIN';
        $status = 'ACTIVE';
    }

    if (empty($full_name) || !in_array($role, ['ADMIN', 'CASHIER', 'WAREHOUSE']) || !in_array($status, ['ACTIVE', 'INACTIVE'])) {
        $error = 'Data formulir tidak valid.';
    } else {
        if (!empty($new_password)) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $update = $pdo->prepare("
                UPDATE users 
                SET full_name = :fn, role = :r, status = :s, password = :p 
                WHERE id = :id
            ");
            $update->execute([
                ':fn' => $full_name,
                ':r'  => $role,
                ':s'  => $status,
                ':p'  => $hashed,
                ':id' => $id
            ]);
            log_activity($_SESSION['user_id'], $_SESSION['role'], 'RESET_PASSWORD', 'USER_MANAGEMENT', "Reset password untuk user: {$user['username']}");
        } else {
            $update = $pdo->prepare("
                UPDATE users 
                SET full_name = :fn, role = :r, status = :s 
                WHERE id = :id
            ");
            $update->execute([
                ':fn' => $full_name,
                ':r'  => $role,
                ':s'  => $status,
                ':id' => $id
            ]);
        }

        log_activity($_SESSION['user_id'], $_SESSION['role'], 'UPDATE_USER', 'USER_MANAGEMENT', "Memperbarui profil user {$user['username']}");
        $_SESSION['flash_success'] = "Data user {$user['username']} berhasil diperbarui.";
        header("Location: users.php");
        exit();
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-lg mx-auto bg-white border border-neutral-200 rounded-xl p-6 shadow-xs">
    <div class="mb-6 flex items-center justify-between">
        <h3 class="text-sm font-bold text-neutral-900">Edit Data Pengguna</h3>
        <a href="users.php" class="text-xs text-neutral-500 hover:text-neutral-900">&larr; Kembali</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="mb-4 p-3 text-xs text-red-700 bg-red-50 border border-red-200 rounded-lg">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="user-edit.php?id=<?php echo $user['id']; ?>" class="space-y-4">
        <?php echo csrf_field(); ?>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Username (Tetap)</label>
            <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled class="w-full px-3 py-2 text-xs border border-neutral-200 bg-neutral-50 text-neutral-500 rounded-lg">
        </div>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900">
        </div>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Role / Hak Akses</label>
            <?php if ($user['id'] === SYSTEM_ADMIN_ID): ?>
                <input type="text" value="ADMIN (System Administrator - Protected)" disabled class="w-full px-3 py-2 text-xs border border-neutral-200 bg-neutral-50 text-neutral-500 rounded-lg">
                <input type="hidden" name="role" value="ADMIN">
            <?php else: ?>
                <select name="role" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900 bg-white">
                    <option value="CASHIER" <?php echo $user['role'] === 'CASHIER' ? 'selected' : ''; ?>>KASIR (Point of Sale)</option>
                    <option value="WAREHOUSE" <?php echo $user['role'] === 'WAREHOUSE' ? 'selected' : ''; ?>>GUDANG (Barang, Stok, Pembelian)</option>
                    <option value="ADMIN" <?php echo $user['role'] === 'ADMIN' ? 'selected' : ''; ?>>ADMINISTRATOR</option>
                </select>
            <?php endif; ?>
        </div>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Status Akun</label>
            <?php if ($user['id'] === SYSTEM_ADMIN_ID): ?>
                <input type="text" value="ACTIVE (Protected)" disabled class="w-full px-3 py-2 text-xs border border-neutral-200 bg-neutral-50 text-neutral-500 rounded-lg">
                <input type="hidden" name="status" value="ACTIVE">
            <?php else: ?>
                <select name="status" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900 bg-white">
                    <option value="ACTIVE" <?php echo $user['status'] === 'ACTIVE' ? 'selected' : ''; ?>>AKTIF</option>
                    <option value="INACTIVE" <?php echo $user['status'] === 'INACTIVE' ? 'selected' : ''; ?>>NON-AKTIF</option>
                </select>
            <?php endif; ?>
        </div>

        <div class="pt-2 border-t border-neutral-100">
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Reset Password (Opsional)</label>
            <input type="password" name="new_password" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900" placeholder="Kosongkan jika tidak ingin mengubah password">
        </div>

        <div class="pt-4 flex justify-end gap-2">
            <a href="users.php" class="btn btn-white">Batal</a>
            <button type="submit" class="btn btn-black">Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
