<?php
/**
 * Admin Profile
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/activity.php';
require_once __DIR__ . '/../core/csrf.php';

require_role('ADMIN');

$page_title = 'Profil Saya';
$page_heading = 'Pengaturan Profil';
$user_id = $_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validate_csrf_token();
    $full_name = trim($_POST['full_name'] ?? '');
    $new_pass = (string)($_POST['new_password'] ?? '');

    if (empty($full_name)) {
        $error = 'Nama lengkap wajib diisi.';
    } else {
        if (!empty($new_pass)) {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET full_name = :fn, password = :p WHERE id = :id");
            $stmt->execute([':fn' => $full_name, ':p' => $hashed, ':id' => $user_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET full_name = :fn WHERE id = :id");
            $stmt->execute([':fn' => $full_name, ':id' => $user_id]);
        }
        $_SESSION['full_name'] = $full_name;
        $_SESSION['flash_success'] = 'Profil Anda berhasil diperbarui.';
        header("Location: profile.php");
        exit();
    }
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$current = $stmt->fetch();

include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-md mx-auto bg-white border border-neutral-200 rounded-xl p-6 shadow-xs">
    <h3 class="text-sm font-bold text-neutral-900 mb-4">Informasi Akun</h3>

    <?php if (!empty($error)): ?>
        <div class="mb-4 p-3 text-xs text-red-700 bg-red-50 border border-red-200 rounded-lg">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="profile.php" class="space-y-4">
        <?php echo csrf_field(); ?>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Username</label>
            <input type="text" value="<?php echo htmlspecialchars($current['username']); ?>" disabled class="w-full px-3 py-2 text-xs border border-neutral-200 bg-neutral-50 text-neutral-500 rounded-lg">
        </div>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($current['full_name']); ?>" required class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900">
        </div>

        <div>
            <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">Password Baru (Opsional)</label>
            <input type="password" name="new_password" class="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900" placeholder="Kosongkan jika tidak diubah">
        </div>

        <div class="pt-4 flex justify-end">
            <button type="submit" class="btn btn-black">Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
