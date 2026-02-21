<?php
include 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        die("Unauthorized access");
    }

    $type = $_POST['type']; // 'in' or 'out'
    $voucher_no = $_POST['voucher_no'];
    $date = $_POST['date'];
    $company_id = intval($_POST['company_id']);
    $user_id = $_SESSION['user_id'];
    $notes = $conn->real_escape_string($_POST['notes']);

    $product_ids = $_POST['product_ids'];
    $quantities = $_POST['quantities'];
    $item_notes = $_POST['item_notes'];

    $total_qty = array_sum($quantities);

    // Start Transaction
    $conn->begin_transaction();

    try {
        // 1. Insert Voucher Header
        $stmt = $conn->prepare("INSERT INTO vouchers (voucher_no, type, date, user_id, company_id, notes, total_qty) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiisi", $voucher_no, $type, $date, $user_id, $company_id, $notes, $total_qty);
        $stmt->execute();
        $voucher_db_id = $conn->insert_id;

        // 2. Insert Items and Update Stock
        foreach ($product_ids as $index => $pid_raw) {
            $qty = intval($quantities[$index]);
            $i_notes = $conn->real_escape_string($item_notes[$index]);

            // Get actual Product ID (in case user entered barcode)
            $p_res = $conn->query("SELECT id, name FROM products WHERE id = '$pid_raw' OR barcode = '$pid_raw' LIMIT 1");
            $p_row = $p_res->fetch_assoc();
            if (!$p_row)
                throw new Exception("Product $pid_raw not found");
            $product_id = $p_row['id'];

            // Save Item
            $stmt_item = $conn->prepare("INSERT INTO voucher_items (voucher_id, product_id, quantity, notes) VALUES (?, ?, ?, ?)");
            $stmt_item->bind_param("iiis", $voucher_db_id, $product_id, $qty, $i_notes);
            $stmt_item->execute();

            // Update Stock
            if ($type === 'in') {
                $conn->query("UPDATE products SET quantity = quantity + $qty WHERE id = $product_id");
            } else {
                // Check stock again for safety
                $check = $conn->query("SELECT quantity FROM products WHERE id = $product_id")->fetch_assoc();
                if ($check['quantity'] < $qty)
                    throw new Exception("Insufficient stock for " . $p_row['name']);

                $conn->query("UPDATE products SET quantity = quantity - $qty WHERE id = $product_id");
            }

            // Log legacy movement
            $mv_type = ($type === 'in' ? 'add' : 'withdraw');
            $mv_notes = "Voucher #$voucher_no | " . $i_notes;

            // Get post-movement stock for new_quantity column
            $new_stock_res = $conn->query("SELECT quantity FROM products WHERE id = $product_id");
            $new_stock = $new_stock_res->fetch_assoc()['quantity'];

            $stmt_mv = $conn->prepare("INSERT INTO movements (product_id, movement_type, quantity, new_quantity, notes) VALUES (?, ?, ?, ?, ?)");
            $stmt_mv->bind_param("isdis", $product_id, $mv_type, $qty, $new_stock, $mv_notes);
            $stmt_mv->execute();
        }

        $conn->commit();
        header("Location: voucher_print.php?id=" . $voucher_db_id . "&success=1");
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        die("خطأ في الحفظ: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit;
}
?>