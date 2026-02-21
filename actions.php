<?php
session_start();
require_once 'config.php';

/** @var mysqli $conn */


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: products.php?err=unauthorized");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['action'])) {
        die("Error: No action specified. (Possible cause: File too large and POST data dropped)");
    }

    $action = $_POST['action'];

    // ADD PRODUCT
    if ($action == 'add_product') {
        $name = $conn->real_escape_string($_POST['name']);
        $barcode = !empty($_POST['barcode']) ? $conn->real_escape_string($_POST['barcode']) : '';
        $company_id = intval($_POST['company_id']);
        $quantity = intval($_POST['quantity'] ?? 0);
        $min_quantity = intval($_POST['min_quantity'] ?? 2500);
        $image_name = "";

        // Handle Image/PDF Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = time() . "_" . uniqid() . "." . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image_name);
        }

        $sql = "INSERT INTO products (name, barcode, company_id, quantity, min_quantity, image)
                VALUES ('$name', '$barcode', $company_id, $quantity, $min_quantity, '$image_name')";

        if ($conn->query($sql)) {
            $product_id = ($conn instanceof mysqli) ? $conn->insert_id : 0;
            // Log initial movement if quantity > 0
            if ($quantity > 0) {
                $conn->query("INSERT INTO movements (product_id, movement_type, quantity, new_quantity, notes)
                              VALUES ($product_id, 'add', $quantity, $quantity, 'الرصيد الافتتاحي')");
            }
            header("Location: products.php?msg=added");
            exit;
        } else {
            die("Error: " . $conn->error);
        }
    }

    // UPDATE STOCK (from product details)
    if ($action == 'update_stock') {
        $product_id = intval($_POST['product_id']);
        $type = $_POST['movement_type'];
        $amount = intval($_POST['amount']);
        $notes = $conn->real_escape_string($_POST['notes']);

        $res = $conn->query("SELECT quantity FROM products WHERE id = $product_id");
        $row = $res->fetch_assoc();
        $current_qty = $row['quantity'];

        $new_qty = ($type == 'add') ? ($current_qty + $amount) : ($current_qty - $amount);

        $conn->query("UPDATE products SET quantity = $new_qty WHERE id = $product_id");
        $conn->query("INSERT INTO movements (product_id, movement_type, quantity, previous_quantity, new_quantity, notes)
                      VALUES ($product_id, '$type', $amount, $current_qty, $new_qty, '$notes')");

        header("Location: product_details.php?id=$product_id&msg=updated");
        exit;
    }

    // UPDATE PRODUCT (from edit page)
    if ($action == 'update_product') {
        $id = intval($_POST['id']);
        $name = $conn->real_escape_string($_POST['name']);
        $barcode = !empty($_POST['barcode']) ? $conn->real_escape_string($_POST['barcode']) : '';
        $company_id = intval($_POST['company_id']);
        $quantity = intval($_POST['quantity']);
        $min_quantity = intval($_POST['min_quantity']);

        $image_sql = "";
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = time() . "_" . uniqid() . "." . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image_name);
            $image_sql = ", image='$image_name'";
        }

        $sql = "UPDATE products SET name='$name', barcode='$barcode', company_id=$company_id, 
                quantity=$quantity, min_quantity=$min_quantity $image_sql WHERE id=$id";

        if ($conn->query($sql)) {
            header("Location: products.php?msg=updated");
            exit;
        } else {
            die("Error: " . $conn->error);
        }
    }
}
?>