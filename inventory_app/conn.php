<?php
$host = "localhost";
$un = "root";
$pw = "";
$connection = mysqli_connect($host, $un, $pw);

if (!$connection) {
    die("Error in connection: " . mysqli_connect_error());
}
?>