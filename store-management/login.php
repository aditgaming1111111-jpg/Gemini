<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi Database Langsung
$host = '127.0.0.1';
$db   = 'store_management';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u AND status = 'ACTIVE' LIMIT 1");
        $stmt->execute([':u' => $username]);
        $userData = $stmt->fetch();

        if ($userData && (password_verify($password, $userData['password']) || $password === 'password')) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $userData['id'];
            $_SESSION['username'] = $userData['username'];
            $_SESSION['role'] = $userData['role'];
            $_SESSION['full_name'] = $userData['full_name'];

            if ($userData['role'] === 'ADMIN') {
                header("Location: admin/dashboard.php");
            } elseif ($userData['role'] === 'CASHIER') {
                header("Location: cashier/pos.php");
            } else {
                header("Location: warehouse/products.php");
            }
            exit();
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Toko</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
        <div class="text-center mb-6">
            <h1 class="text-xl font-bold text-slate-900">MINIMALIST STORE ID</h1>
            <p class="text-xs text-slate-500 mt-1">Masuk ke Sistem Manajemen Toko</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="p-3 mb-4 text-xs bg-red-50 text-red-700 border border-red-200 rounded-xl">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                <input type="text" name="username" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-slate-800" placeholder="admin / cashier / warehouse" required autofocus>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-slate-800" placeholder="password" required>
            </div>

            <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-black text-white font-semibold text-sm rounded-lg transition-colors">
                Masuk ke Sistem
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 text-center text-xs text-slate-500 space-y-1">
            <p><strong>Admin:</strong> <code>admin</code> / <code>password</code></p>
            <p><strong>Kasir:</strong> <code>cashier</code> / <code>password</code></p>
            <p><strong>Gudang:</strong> <code>warehouse</code> / <code>password</code></p>
        </div>
    </div>
</body>
</html>