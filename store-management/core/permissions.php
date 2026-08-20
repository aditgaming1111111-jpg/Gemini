<?php
/**
 * Role-Based Access Control (RBAC) & Authorization Guards
 * Section 2, 25, 50 PRD
 */

function current_user() {
    return $_SESSION['user'] ?? null;
}

function is_authenticated() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['role']);
}

function require_auth() {
    if (!is_authenticated()) {
        header("Location: " . APP_URL . "/login.php");
        exit();
    }
}

function require_role($allowed_roles) {
    require_auth();
    
    if (!is_array($allowed_roles)) {
        $allowed_roles = [$allowed_roles];
    }
    
    $user_role = $_SESSION['role'] ?? '';
    
    if (!in_array($user_role, $allowed_roles, true)) {
        // Log unauthorized attempt
        if (function_exists('log_activity')) {
            log_activity(
                $_SESSION['user_id'] ?? null,
                $user_role,
                'UNAUTHORIZED_ACCESS_ATTEMPT',
                'SECURITY',
                'Mencoba mengakses rute terlarang: ' . ($_SERVER['REQUEST_URI'] ?? '')
            );
        }
        
        http_response_code(403);
        include __DIR__ . '/../403.php';
        exit();
    }
}

function redirect_by_role($role) {
    switch (strtoupper($role)) {
        case 'ADMIN':
            header("Location: " . APP_URL . "/admin/dashboard.php");
            break;
        case 'CASHIER':
            header("Location: " . APP_URL . "/cashier/pos.php");
            break;
        case 'WAREHOUSE':
            header("Location: " . APP_URL . "/warehouse/products.php");
            break;
        default:
            header("Location: " . APP_URL . "/login.php");
            break;
    }
    exit();
}
