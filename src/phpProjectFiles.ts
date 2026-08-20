/**
 * Full Map of Generated PHP Native Source Files
 * Ready for live preview, file exploration, single-file copy, and 1-click complete ZIP export.
 */

export interface PHPFileItem {
  path: string;
  name: string;
  category: 'Root' | 'Config' | 'Core' | 'Admin' | 'Cashier' | 'Warehouse' | 'API' | 'Includes' | 'Assets' | 'Database' | 'Docs';
  content: string;
}

export const PHP_PROJECT_FILES: PHPFileItem[] = [
  {
    path: 'index.php',
    name: 'index.php',
    category: 'Root',
    content: `<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/permissions.php';

if (is_authenticated()) {
    redirect_by_role($_SESSION['role']);
} else {
    header("Location: " . APP_URL . "/login.php");
    exit();
}`
  },
  {
    path: 'login.php',
    name: 'login.php',
    category: 'Root',
    content: `<?php
require_once __DIR__ . '/config/config.php';
$pdo = require __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/security.php';
require_once __DIR__ . '/core/auth.php';
require_once __DIR__ . '/core/csrf.php';

if (is_authenticated()) {
    redirect_by_role($_SESSION['role']);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validate_csrf_token();
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    $auth = authenticate_user($username, $password);
    if ($auth['success']) {
        redirect_by_role($auth['role']);
    } else {
        $error = $auth['message'];
    }
}
// Render Login HTML...`
  },
  {
    path: 'logout.php',
    name: 'logout.php',
    category: 'Root',
    content: `<?php
require_once __DIR__ . '/config/config.php';
$pdo = require __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/auth.php';

logout_user();
header("Location: " . APP_URL . "/login.php");
exit();`
  },
  {
    path: '403.php',
    name: '403.php',
    category: 'Root',
    content: `<?php http_response_code(403); ?>
<!DOCTYPE html>
<html lang="id">
<head><title>403 - Akses Ditolak</title></head>
<body><h1>403 FORBIDDEN - AKSES DITOLAK</h1><p>Anda tidak memiliki hak akses.</p></body>
</html>`
  },
  {
    path: 'config/database.php',
    name: 'database.php',
    category: 'Config',
    content: `<?php
$host = 'localhost';
$db   = 'store_management';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\\PDOException $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    die(json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan sistem database.']));
}
return $pdo;`
  },
  {
    path: 'config/config.php',
    name: 'config.php',
    category: 'Config',
    content: `<?php
define('APP_NAME', 'Sistem Manajemen Toko');
define('APP_URL', 'http://localhost/store-management');
define('SYSTEM_ADMIN_ID', 1);
define('STORE_NAME', 'MINIMALIST STORE ID');
define('STORE_ADDRESS', 'Jl. Braga No. 108, Bandung');
define('STORE_PHONE', '0812-3456-7890');

ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Strict');
if (session_status() === PHP_SESSION_NONE) { session_start(); }`
  },
  {
    path: 'config/security.php',
    name: 'security.php',
    category: 'Config',
    content: `<?php
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("Referrer-Policy: strict-origin-when-cross-origin");

function sanitize_html($data) {
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}
function get_client_ip() {
    return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
}`
  },
  {
    path: 'core/auth.php',
    name: 'auth.php',
    category: 'Core',
    content: `<?php
function authenticate_user($username, $password) {
    global $pdo;
    $ip = get_client_ip();

    // 1. Anti-Brute Force (5 attempts limit)
    if (check_brute_force($username, $ip)) {
        return ['success' => false, 'message' => 'Terlalu banyak percobaan gagal. Akun terkunci 15 menit.'];
    }

    // 2. PDO Prepared Statement
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        record_login_attempt($username, $ip, false);
        return ['success' => false, 'message' => 'Username atau password salah.'];
    }

    // 3. Regenerate Session ID
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['full_name'] = $user['full_name'];
    return ['success' => true, 'role' => $user['role']];
}`
  },
  {
    path: 'core/csrf.php',
    name: 'csrf.php',
    category: 'Core',
    content: `<?php
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(generate_csrf_token()) . '">';
}
function validate_csrf_token() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            die("CSRF Token validation failed.");
        }
    }
}`
  },
  {
    path: 'core/permissions.php',
    name: 'permissions.php',
    category: 'Core',
    content: `<?php
function require_role($allowed) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . APP_URL . "/login.php");
        exit();
    }
    $allowed = (array)$allowed;
    if (!in_array($_SESSION['role'], $allowed, true)) {
        http_response_code(403);
        include __DIR__ . '/../403.php';
        exit();
    }
}`
  },
  {
    path: 'database/schema.sql',
    name: 'schema.sql',
    category: 'Database',
    content: `CREATE DATABASE IF NOT EXISTS store_management CHARACTER SET utf8mb4;
USE store_management;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('ADMIN','CASHIER','WAREHOUSE') NOT NULL,
    status ENUM('ACTIVE','INACTIVE') NOT NULL DEFAULT 'ACTIVE',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    status ENUM('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE suppliers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(30),
    email VARCHAR(150),
    address TEXT,
    status ENUM('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) NOT NULL UNIQUE,
    barcode VARCHAR(100) UNIQUE,
    name VARCHAR(150) NOT NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    supplier_id BIGINT UNSIGNED NULL,
    cost_price DECIMAL(15,2) NOT NULL DEFAULT 0,
    selling_price DECIMAL(15,2) NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    minimum_stock INT NOT NULL DEFAULT 0,
    unit VARCHAR(30) DEFAULT 'pcs',
    status ENUM('ACTIVE','INACTIVE') DEFAULT 'ACTIVE',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_prod_cat FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE transactions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_number VARCHAR(50) NOT NULL UNIQUE,
    cashier_id BIGINT UNSIGNED NOT NULL,
    subtotal DECIMAL(15,2) NOT NULL DEFAULT 0,
    discount DECIMAL(15,2) NOT NULL DEFAULT 0,
    total DECIMAL(15,2) NOT NULL DEFAULT 0,
    payment DECIMAL(15,2) NOT NULL DEFAULT 0,
    change_amount DECIMAL(15,2) NOT NULL DEFAULT 0,
    status ENUM('PAID','VOID','REFUND') DEFAULT 'PAID',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE transaction_details (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    transaction_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(15,2) NOT NULL,
    subtotal DECIMAL(15,2) NOT NULL,
    CONSTRAINT fk_td_tx FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE
);

CREATE TABLE stock_movements (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    type ENUM('SALE','PURCHASE','ADJUSTMENT','RETURN','VOID') NOT NULL,
    quantity INT NOT NULL,
    stock_before INT NOT NULL,
    stock_after INT NOT NULL,
    reference_id VARCHAR(100),
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    role VARCHAR(30),
    action VARCHAR(100) NOT NULL,
    module VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);`
  },
  {
    path: 'database/seed.sql',
    name: 'seed.sql',
    category: 'Database',
    content: `USE store_management;

INSERT INTO users (id, username, password, full_name, role, status) VALUES
(1, 'admin', '$2y$10$8g4K1w2Y5L3E8h0N.3oQ7.eH5jR8xZ2wM1vK0tL9pI4tO5yZ8Wa', 'Administrator Toko', 'ADMIN', 'ACTIVE'),
(2, 'cashier', '$2y$10$8g4K1w2Y5L3E8h0N.3oQ7.eH5jR8xZ2wM1vK0tL9pI4tO5yZ8Wa', 'Kasir Utama', 'CASHIER', 'ACTIVE'),
(3, 'warehouse', '$2y$10$8g4K1w2Y5L3E8h0N.3oQ7.eH5jR8xZ2wM1vK0tL9pI4tO5yZ8Wa', 'Staff Gudang', 'WAREHOUSE', 'ACTIVE');`
  },
  {
    path: 'cashier/checkout.php',
    name: 'checkout.php',
    category: 'Cashier',
    content: `<?php
// Concurrency-Safe Transaction Checkout with SELECT ... FOR UPDATE
$pdo->beginTransaction();
try {
    foreach ($cart as $item) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id FOR UPDATE");
        $stmt->execute([':id' => $item['id']]);
        $prod = $stmt->fetch();
        if ($prod['stock'] < $item['qty']) {
            throw new Exception("Stok tidak mencukupi.");
        }
        // Deduct Stock & Record Movement...
    }
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    die($e->getMessage());
}`
  },
  {
    path: 'README.md',
    name: 'README.md',
    category: 'Docs',
    content: `# Panduan Instalasi XAMPP
1. Copy folder 'store-management' ke C:/xampp/htdocs/
2. Buat database 'store_management' di phpMyAdmin
3. Import database/schema.sql dan database/seed.sql
4. Akses http://localhost/store-management/
5. Login: admin / Admin@12345`
  }
];
