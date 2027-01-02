<?php
include "conn.php";
mysqli_select_db($connection, "inventory_db");

$tbl = "CREATE TABLE IF NOT EXISTS items (
    sku VARCHAR(30) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    qty INT NOT NULL,
    price DECIMAL(10,2) NOT NULL
)";

$res = mysqli_query($connection, $tbl);

if ($res) {
    echo "Table created successfully";
} else {
    echo "Error in creating a Table: " . mysqli_error($connection);
}
?>