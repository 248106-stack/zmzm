<?php
include 'config.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("يجب تسجيل الدخول أولاً!");
}

$user_id = $_SESSION['user_id'];

// Get first company and some products
$company_result = $conn->query("SELECT id FROM companies LIMIT 1");
if ($company_result->num_rows == 0) {
    die("لا توجد شركات في النظام! أضف شركة أولاً.");
}
$company_id = $company_result->fetch_assoc()['id'];

$products_result = $conn->query("SELECT id, name FROM products LIMIT 5");
if ($products_result->num_rows == 0) {
    die("لا توجد منتجات في النظام! أضف منتجات أولاً.");
}

$products = [];
while ($p = $products_result->fetch_assoc()) {
    $products[] = $p;
}

// Create sample vouchers across different dates
$sample_data = [
    ['type' => 'in', 'date' => '2026-01-15', 'qty' => 100],
    ['type' => 'out', 'date' => '2026-01-20', 'qty' => 30],
    ['type' => 'in', 'date' => '2026-02-05', 'qty' => 200],
    ['type' => 'out', 'date' => '2026-02-10', 'qty' => 50],
    ['type' => 'in', 'date' => '2026-02-15', 'qty' => 150],
];

echo "<h2>إنشاء بيانات تجريبية...</h2>";

foreach ($sample_data as $index => $data) {
    $type = $data['type'];
    $date = $data['date'];
    $qty = $data['qty'];

    $voucher_no = ($type == 'in' ? 'IN-' : 'OUT-') . str_pad($index + 1, 4, '0', STR_PAD_LEFT);

    // Insert voucher
    $stmt = $conn->prepare("INSERT INTO vouchers (voucher_no, type, date, user_id, company_id, notes, total_qty) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $notes = "بيانات تجريبية للاختبار";
    $stmt->bind_param("sssiisi", $voucher_no, $type, $date, $user_id, $company_id, $notes, $qty);
    $stmt->execute();
    $voucher_id = $conn->insert_id;

    // Add items (use first product for simplicity)
    $product_id = $products[0]['id'];

    $stmt_item = $conn->prepare("INSERT INTO voucher_items (voucher_id, product_id, quantity, notes) VALUES (?, ?, ?, ?)");
    $item_notes = "صنف تجريبي";
    $stmt_item->bind_param("iiis", $voucher_id, $product_id, $qty, $item_notes);
    $stmt_item->execute();

    // Update product stock
    if ($type == 'in') {
        $conn->query("UPDATE products SET quantity = quantity + $qty WHERE id = $product_id");
    } else {
        $conn->query("UPDATE products SET quantity = quantity - $qty WHERE id = $product_id");
    }

    // Get new quantity
    $new_qty_result = $conn->query("SELECT quantity FROM products WHERE id = $product_id");
    $new_qty = $new_qty_result->fetch_assoc()['quantity'];

    // Insert movement
    $mv_type = ($type == 'in' ? 'add' : 'withdraw');
    $mv_notes = "Voucher #$voucher_no | " . $item_notes;

    // Use timestamp for the date to include time variation
    $timestamp = $date . ' ' . sprintf('%02d:%02d:00', rand(8, 17), rand(0, 59));

    $stmt_mv = $conn->prepare("INSERT INTO movements (product_id, movement_type, quantity, new_quantity, notes, created_at) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt_mv->bind_param("isdiss", $product_id, $mv_type, $qty, $new_qty, $mv_notes, $timestamp);
    $stmt_mv->execute();

    echo "✅ تم إنشاء: $voucher_no - التاريخ: $date - الكمية: $qty<br>";
}

echo "<br><h3 style='color:green;'>✅ تم بنجاح! تم إنشاء " . count($sample_data) . " سندات تجريبية.</h3>";
echo "<p><a href='product_ledger.php'>اذهب لكشف حساب المنتجات</a> | <a href='vouchers_view.php'>عرض السندات</a></p>";
?>