<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: movements.php?err=unauthorized");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete the movement record
    $conn->query("DELETE FROM movements WHERE id = $id");

    header("Location: movements.php?msg=deleted");
} else {
    header("Location: movements.php");
}
?>
