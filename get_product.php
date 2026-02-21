<?php
include 'config.php';
header('Content-Type: application/json');

$id = isset($_GET['id']) ? $conn->real_escape_string($_GET['id']) : '';

if (empty($id)) {
    echo json_encode(['success' => false, 'message' => 'Empty ID']);
    exit;
}

// Search by ID or Barcode
$query = "SELECT id, name, unit, quantity FROM products WHERE id = '$id' OR barcode = '$id' LIMIT 1";
$result = $conn->query($query);

if ($result && $row = $result->fetch_assoc()) {
    echo json_encode([
        'success' => true,
        'id' => $row['id'],
        'name' => $row['name'],
        'unit' => $row['unit'],
        'stock' => $row['quantity']
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
}
?>