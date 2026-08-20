<?php
/**
 * POS Checkout Engine with Database Transactions & Concurrency Locking
 * Section 8, 9, 30, 51, 52, 53 PRD
 */
require_once __DIR__ . '/../config/config.php';
$pdo = require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../core/permissions.php';
require_once __DIR__ . '/../core/activity.php';
require_once __DIR__ . '/../core/csrf.php';

require_role('CASHIER');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: pos.php");
    exit();
}

validate_csrf_token();

$cart_json = $_POST['cart_data'] ?? '[]';
$cart_items = json_decode($cart_json, true);
$discount_input = (float)($_POST['discount'] ?? 0);
$payment_input = (float)($_POST['payment'] ?? 0);
$cashier_id = $_SESSION['user_id'];

if (empty($cart_items) || !is_array($cart_items)) {
    $_SESSION['flash_error'] = 'Keranjang belanja tidak boleh kosong.';
    header("Location: pos.php");
    exit();
}

try {
    // 1. BEGIN TRANSACTION (Section 8, 30 PRD)
    $pdo->beginTransaction();

    $calculated_subtotal = 0;
    $validated_items = [];

    // 2. Validate Products & Lock Stock using SELECT ... FOR UPDATE
    foreach ($cart_items as $item) {
        $product_id = (int)($item['id'] ?? 0);
        $qty = (int)($item['qty'] ?? 0);

        if ($qty <= 0) {
            throw new Exception("Jumlah item tidak valid.");
        }

        // Lock row
        $stmtLock = $pdo->prepare("SELECT id, sku, name, selling_price, stock, status FROM products WHERE id = :id FOR UPDATE");
        $stmtLock->execute([':id' => $product_id]);
        $prod = $stmtLock->fetch();

        if (!$prod || $prod['status'] !== 'ACTIVE') {
            throw new Exception("Produk tidak ditemukan atau tidak aktif.");
        }

        // Check Stock
        if ($prod['stock'] < $qty) {
            throw new Exception("Stok tidak mencukupi untuk {$prod['name']} (Sisa stok: {$prod['stock']}).");
        }

        $item_subtotal = $prod['selling_price'] * $qty;
        $calculated_subtotal += $item_subtotal;

        $validated_items[] = [
            'product_id'   => $prod['id'],
            'sku'          => $prod['sku'],
            'name'         => $prod['name'],
            'price'        => $prod['selling_price'], // Crucial: store exact current selling price
            'qty'          => $qty,
            'subtotal'     => $item_subtotal,
            'stock_before' => $prod['stock'],
            'stock_after'  => $prod['stock'] - $qty
        ];
    }

    // 3. Server-side Financial Calculations
    $discount = max(0, $discount_input);
    $total_bill = max(0, $calculated_subtotal - $discount);

    if ($payment_input < $total_bill) {
        throw new Exception("Pembayaran tidak mencukupi. Tagihan: Rp " . number_format($total_bill, 0, ',', '.') . ", Pembayaran: Rp " . number_format($payment_input, 0, ',', '.'));
    }

    $change_amount = $payment_input - $total_bill;

    // 4. Generate Unique Invoice Number (INV-YYYYMMDD-XXXX)
    $today_prefix = 'INV-' . date('Ymd') . '-';
    $stmtSeq = $pdo->prepare("SELECT COUNT(*) FROM transactions WHERE invoice_number LIKE :prefix");
    $stmtSeq->execute([':prefix' => $today_prefix . '%']);
    $seq = (int)$stmtSeq->fetchColumn() + 1;
    $invoice_number = $today_prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

    // 5. Insert Transaction Record
    $stmtTx = $pdo->prepare("
        INSERT INTO transactions (invoice_number, cashier_id, subtotal, discount, total, payment, change_amount, status, created_at)
        VALUES (:inv, :cashier_id, :subtotal, :discount, :total, :payment, :change, 'PAID', NOW())
    ");
    $stmtTx->execute([
        ':inv'        => $invoice_number,
        ':cashier_id' => $cashier_id,
        ':subtotal'   => $calculated_subtotal,
        ':discount'   => $discount,
        ':total'      => $total_bill,
        ':payment'    => $payment_input,
        ':change'     => $change_amount
    ]);
    $transaction_id = $pdo->lastInsertId();

    // 6. Insert Transaction Details, Deduct Stock & Record Stock Movements
    $stmtDetail = $pdo->prepare("
        INSERT INTO transaction_details (transaction_id, product_id, quantity, price, subtotal)
        VALUES (:tx_id, :prod_id, :qty, :price, :subtotal)
    ");

    $stmtUpdateStock = $pdo->prepare("
        UPDATE products SET stock = stock - :qty WHERE id = :prod_id
    ");

    $stmtStockMove = $pdo->prepare("
        INSERT INTO stock_movements (product_id, user_id, type, quantity, stock_before, stock_after, reference_id, note, created_at)
        VALUES (:prod_id, :user_id, 'SALE', :qty, :sb, :sa, :ref, :note, NOW())
    ");

    foreach ($validated_items as $v) {
        // Detail
        $stmtDetail->execute([
            ':tx_id'    => $transaction_id,
            ':prod_id'  => $v['product_id'],
            ':qty'      => $v['qty'],
            ':price'    => $v['price'],
            ':subtotal' => $v['subtotal']
        ]);

        // Stock Update
        $stmtUpdateStock->execute([
            ':qty'     => $v['qty'],
            ':prod_id' => $v['product_id']
        ]);

        // Stock Movement Log
        $stmtStockMove->execute([
            ':prod_id'  => $v['product_id'],
            ':user_id'  => $cashier_id,
            ':qty'      => -$v['qty'],
            ':sb'       => $v['stock_before'],
            ':sa'       => $v['stock_after'],
            ':ref'      => $invoice_number,
            ':note'     => "Stok produk {$v['sku']} berkurang dari {$v['stock_before']} menjadi {$v['stock_after']} karena transaksi {$invoice_number}."
        ]);
    }

    // 7. Insert Activity Log
    log_activity(
        $cashier_id,
        'CASHIER',
        'TRANSACTION',
        'POS',
        "Kasir menyelesaikan transaksi {$invoice_number} senilai Rp " . number_format($total_bill, 0, ',', '.')
    );

    // 8. COMMIT TRANSACTION
    $pdo->commit();

    $_SESSION['flash_success'] = "Transaksi {$invoice_number} berhasil diproses.";
    header("Location: invoice.php?id=" . $transaction_id);
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Transaction Failed: " . $e->getMessage());
    $_SESSION['flash_error'] = $e->getMessage();
    header("Location: pos.php");
    exit();
}
