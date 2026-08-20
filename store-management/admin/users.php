<?php
/**
 * User Management List & Action Handler
 * Section 21, 22, 55 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/activity.php';
require_once __DIR__ . '/../core/csrf.php';

require_role('ADMIN');

$page_title = 'Kelola User';
$page_heading = 'User Management';

// Handle Toggle Status (Active / Inactive)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_status') {
    validate_csrf_token();
    $target_id = (int)($_POST['user_id'] ?? 0);

    // Rule: Admin Utama cannot be disabled
    if ($target_id === SYSTEM_ADMIN_ID) {
        $_SESSION['flash_error'] = 'Admin utama sistem tidak dapat dinonaktifkan demi keamanan.';
        header("Location: users.php");
        exit();
    }

    $stmt = $pdo->prepare("SELECT id, username, status, role FROM users WHERE id = :id");
    $stmt->execute([':id' => $target_id]);
    $u = $stmt->fetch();

    if ($u) {
        $new_status = ($u['status'] === 'ACTIVE') ? 'INACTIVE' : 'ACTIVE';
        $update = $pdo->prepare("UPDATE users SET status = :status WHERE id = :id");
        $update->execute([':status' => $new_status, ':id' => $target_id]);

        log_activity(
            $_SESSION['user_id'],
            $_SESSION['role'],
            'TOGGLE_USER_STATUS',
            'USER_MANAGEMENT',
            "Mengubah status user {$u['username']} menjadi {$new_status}."
        );
        $_SESSION['flash_success'] = "Status user {$u['username']} berhasil diubah ke {$new_status}.";
    }
    header("Location: users.php");
    exit();
}

// Fetch all users
$stmt = $pdo->query("SELECT * FROM users ORDER BY id ASC");
$users = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <p class="text-xs text-neutral-500">Kelola kredensial, role, dan hak akses pengguna sistem.</p>
    <a href="user-create.php" class="btn btn-black flex items-center gap-1.5 shadow-xs">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        <span>Tambah User Baru</span>
    </a>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Nama Lengkap</th>
                <th>Role</th>
                <th>Status</th>
                <th>Terdaftar</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td class="font-mono text-neutral-400">#<?php echo $u['id']; ?></td>
                    <td class="font-semibold text-neutral-900"><?php echo htmlspecialchars($u['username']); ?></td>
                    <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                    <td>
                        <span class="badge <?php echo $u['role'] === 'ADMIN' ? 'badge-neutral' : ($u['role'] === 'CASHIER' ? 'badge-warning' : 'badge-active'); ?>">
                            <?php echo $u['role']; ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge <?php echo $u['status'] === 'ACTIVE' ? 'badge-active' : 'badge-inactive'; ?>">
                            <?php echo $u['status']; ?>
                        </span>
                    </td>
                    <td class="text-neutral-500 text-[11px]"><?php echo date('d M Y, H:i', strtotime($u['created_at'])); ?></td>
                    <td class="text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="user-edit.php?id=<?php echo $u['id']; ?>" class="btn btn-white !py-1 !px-2 text-[11px]">Edit</a>
                            
                            <?php if ($u['id'] !== SYSTEM_ADMIN_ID): ?>
                                <form method="POST" action="users.php" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status user ini?');" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                    <button type="submit" class="btn <?php echo $u['status'] === 'ACTIVE' ? 'btn-white !text-red-600 hover:!bg-red-50' : 'btn-white !text-emerald-600 hover:!bg-emerald-50'; ?> !py-1 !px-2 text-[11px]">
                                        <?php echo $u['status'] === 'ACTIVE' ? 'Nonaktifkan' : 'Aktifkan'; ?>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-[10px] text-neutral-400 italic px-2">Protected</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
