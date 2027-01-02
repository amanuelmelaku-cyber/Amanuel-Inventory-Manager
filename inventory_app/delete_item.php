<?php
require "conn.php";
mysqli_select_db($connection, "inventory_db");

if (isset($_GET['sku'])) {
    $sku = $_GET['sku'];
    $qry = "DELETE FROM items WHERE sku = '$sku'";
    $res = mysqli_query($connection, $qry);

    if ($res) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error in deleting data: " . mysqli_error($connection);
    }
}
?>