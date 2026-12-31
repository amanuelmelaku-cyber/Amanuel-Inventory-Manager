<?php
require "conn.php";
mysqli_select_db($connection, "inventory_db");

if (isset($_POST['add'])) {
    $sku = strtoupper(trim($_POST['sku']));
    $name = trim($_POST['name']);
    $qty = (int)$_POST['qty'];
    $price = (float)$_POST['price'];

    // Check duplicate SKU
    $check_qry = "SELECT sku FROM items WHERE sku = '$sku'";
    $check_res = mysqli_query($connection, $check_qry);

    if (mysqli_num_rows($check_res) > 0) {
        $msg = urlencode("Error: An item with SKU " . $sku . " already exists.");
        header("Location: index.php?error=" . $msg);
        exit();
    }

    $qry = "INSERT INTO items (sku, name, qty, price) VALUES ('$sku', '$name', $qty, $price)";
    $res = mysqli_query($connection, $qry);

    if ($res) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error in inserting data: " . mysqli_error($connection);
    }
}
?>