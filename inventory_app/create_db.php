<?php
include "conn.php";
$db = "CREATE DATABASE IF NOT EXISTS inventory_db";
$res = mysqli_query($connection, $db);

if ($res) {
    echo "Database created successfully";
} else {
    echo "Error in creating a Database: " . mysqli_error($connection);
}
?>