<?php
require "auth.php";
require "validate.php";
require_manager(); // only the manager adds new products

if (isset($_POST['add'])) {
    // Clean up the form input
    $sku = strtoupper(trim($_POST['sku']));
    $name = trim($_POST['name']);
    $qty = trim($_POST['qty']);
    $price = trim($_POST['price']);

    $error = validate_item($sku, $name, $qty, $price);

    // Check for a duplicate SKU
    if ($error === "") {
        $check = mysqli_prepare($connection, "SELECT sku FROM items WHERE sku = ?");
        mysqli_stmt_bind_param($check, "s", $sku);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);
        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "An item with SKU $sku already exists.";
        }
    }

    if ($error !== "") {
        header("Location: index.php?error=" . urlencode($error));
        exit();
    }

    // Save the item
    $stmt = mysqli_prepare($connection, "INSERT INTO items (sku, name, qty, price) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssid", $sku, $name, $qty, $price);
    mysqli_stmt_execute($stmt);

    // Record the opening quantity in the history
    if ($qty > 0) {
        $log = mysqli_prepare($connection, "INSERT INTO movements (sku, type, amount, username) VALUES (?, 'in', ?, ?)");
        mysqli_stmt_bind_param($log, "sis", $sku, $qty, $_SESSION['username']);
        mysqli_stmt_execute($log);
    }
    header("Location: index.php?msg=added");
    exit();
}
header("Location: index.php");
?>
