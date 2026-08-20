<?php
/**
 * Activity Log & Stock Movement Audit Trail
 * Section 16, 17, 18, 19, 20 PRD
 */

function log_activity($user_id, $role, $action, $module, $description) {
    global $pdo;
    if (!$pdo) return;

    try {
        $ip = get_client_ip();
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

        $stmt = $pdo->prepare("
            INSERT INTO activity_logs (user_id, role, action, module, description, ip_address, user_agent, created_at)
            VALUES (:user_id, :role, :action, :module, :description, :ip, :ua, NOW())
        ");
        $stmt->execute([
            ':user_id'     => $user_id,
            ':role'        => $role,
            ':action'      => $action,
            ':module'      => $module,
            ':description' => $description,
            ':ip'          => $ip,
            ':ua'          => $user_agent,
        ]);
    } catch (\Exception $e) {
        error_log("Failed to log activity: " . $e->getMessage());
    }
}

function log_stock_movement($product_id, $user_id, $type, $quantity, $stock_before, $stock_after, $reference_id = null, $note = null) {
    global $pdo;
    if (!$pdo) return;

    try {
        $stmt = $pdo->prepare("
            INSERT INTO stock_movements (product_id, user_id, type, quantity, stock_before, stock_after, reference_id, note, created_at)
            VALUES (:product_id, :user_id, :type, :quantity, :stock_before, :stock_after, :reference_id, :note, NOW())
        ");
        $stmt->execute([
            ':product_id'   => $product_id,
            ':user_id'      => $user_id,
            ':type'         => $type,
            ':quantity'     => $quantity,
            ':stock_before' => $stock_before,
            ':stock_after'  => $stock_after,
            ':reference_id' => $reference_id,
            ':note'         => $note
        ]);
    } catch (\Exception $e) {
        error_log("Failed to log stock movement: " . $e->getMessage());
    }
}
