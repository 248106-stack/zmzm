<?php
include 'config.php';
header('Content-Type: application/json');

$q = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

if (empty($q)) {
    echo json_encode([]);
    exit;
}

$query = "SELECT id, name, barcode, unit, quantity FROM products 
          WHERE name LIKE '%$q%' OR barcode LIKE '%$q%' 
          LIMIT 10";
$result = $conn->query($query);

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode($products);
?>