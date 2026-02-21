<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: products.php?err=unauthorized");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete associated movements first
    $conn->query("DELETE FROM movements WHERE product_id = $id");

    // Delete the product
    $conn->query("DELETE FROM products WHERE id = $id");

    header("Location: products.php?msg=deleted");
} else {
    header("Location: products.php");
}
?>
