<?php
include 'config.php';
$res = $conn->query("SHOW COLUMNS FROM products LIKE 'unit'");
if ($res->num_rows > 0) {
    echo "Unit column exists! ✅";
} else {
    echo "Unit column missing! ❌ Attempting fix...";
    $conn->query("ALTER TABLE products ADD COLUMN unit VARCHAR(50) DEFAULT 'قطعة' AFTER name");
    echo " Fixed. ✅";
}
?>