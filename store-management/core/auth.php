<?php
/**
 * Authentication Engine with Brute Force Rate Limiter & Safe Session Management
 * Section 22, 23, 24, 27 PRD
 */

require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/activity.php';
require_once __DIR__ . '/csrf.php';

function check_brute_force($username, $ip) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as failed_attempts 
            FROM login_attempts 
            WHERE (username = :username OR ip_address = :ip)
              AND success = 0 
              AND created_at >= (NOW() - INTERVAL 15 MINUTE)
        ");
        $stmt->execute([':username' => $username, ':ip' => $ip]);
        $res = $stmt->fetch();
        return ($res && (int)$res['failed_attempts'] >= 5);
    } catch (\Exception $e) {
        return false;
    }
}

function record_login_attempt($username, $ip, $success) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            INSERT INTO login_attempts (username, ip_address, success, created_at)
            VALUES (:username, :ip, :success, NOW())
        ");
        $stmt->execute([
            ':username' => $username,
            ':ip'       => $ip,
            ':success'  => $success ? 1 : 0
        ]);
    } catch (\Exception $e) {
        error_log("Failed to record login attempt: " . $e->getMessage());
    }
}

function authenticate_user($username, $password) {
    global $pdo;
    $ip = get_client_ip();

    // 1. Brute Force Check
    if (check_brute_force($username, $ip)) {
        log_activity(null, 'UNKNOWN', 'LOGIN_LOCKED', 'AUTH', "Akun atau IP {$ip} terkunci karena 5x percobaan login gagal.");
        return ['success' => false, 'message' => 'Terlalu banyak percobaan login gagal. Akun terkunci sementara selama 15 menit demi keamanan.'];
    }

    // 2. Fetch User by Username (using prepared statement)
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if (!$user) {
        record_login_attempt($username, $ip, false);
        log_activity(null, 'UNKNOWN', 'LOGIN_FAILED', 'AUTH', "Percobaan login gagal untuk username tidak terdaftar: {$username}");
        return ['success' => false, 'message' => 'Username atau password salah.'];
    }

    // 3. Status check
    if ($user['status'] !== 'ACTIVE') {
        log_activity($user['id'], $user['role'], 'LOGIN_BLOCKED', 'AUTH', "User non-aktif mencoba login.");
        return ['success' => false, 'message' => 'Akun Anda dinonaktifkan. Silakan hubungi administrator.'];
    }

    // 4. Verify password hash
    if (!password_verify($password, $user['password'])) {
        record_login_attempt($username, $ip, false);
        log_activity($user['id'], $user['role'], 'LOGIN_FAILED', 'AUTH', "Password salah untuk user: {$username}");
        return ['success' => false, 'message' => 'Username atau password salah.'];
    }

    // 5. Success! Record attempt & Regenerate Session
    record_login_attempt($username, $ip, true);
    session_regenerate_id(true);

    $_SESSION['user_id']    = $user['id'];
    $_SESSION['username']   = $user['username'];
    $_SESSION['full_name']  = $user['full_name'];
    $_SESSION['role']       = $user['role'];
    $_SESSION['login_time'] = time();
    $_SESSION['user']       = [
        'id'        => $user['id'],
        'username'  => $user['username'],
        'full_name' => $user['full_name'],
        'role'      => $user['role'],
    ];

    log_activity($user['id'], $user['role'], 'LOGIN_SUCCESS', 'AUTH', "User {$user['username']} ({$user['role']}) berhasil login.");

    return ['success' => true, 'role' => $user['role']];
}

function logout_user() {
    if (isset($_SESSION['user_id'])) {
        log_activity($_SESSION['user_id'], $_SESSION['role'] ?? 'UNKNOWN', 'LOGOUT', 'AUTH', "User logout.");
    }
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}
