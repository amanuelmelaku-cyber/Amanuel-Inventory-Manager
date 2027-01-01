<?php
include "conn.php";
$res = mysqli_query($connection, "CREATE DATABASE IF NOT EXISTS inventory_db");

if ($res) {
    echo "Database created successfully";
} else {
    echo "Error in creating a Database: " . mysqli_error($connection);
}
?>
