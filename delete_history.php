<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: products.php?err=unauthorized");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // Delete all movements for the product
    $sql = "DELETE FROM movements WHERE product_id = $id";
    $redirect = "product_details.php?id=$id&msg=history_cleared";
} else {
    // Delete all movements globally
    $sql = "DELETE FROM movements";
    $redirect = "movements.php?msg=all_history_cleared";
}

if ($conn->query($sql)) {
    header("Location: $redirect");
} else {
    header("Location: movements.php?err=delete_failed");
}
exit;
?>