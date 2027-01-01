<?php
// Connect to MySQL (XAMPP default account)
$connection = mysqli_connect("localhost", "root", "");
if (!$connection) {
    die("Error in connection: " . mysqli_connect_error());
}

// Create the database on first run, then use it
mysqli_query($connection, "CREATE DATABASE IF NOT EXISTS inventory_db");
mysqli_select_db($connection, "inventory_db");

// Products in stock
mysqli_query($connection, "CREATE TABLE IF NOT EXISTS items (
    sku VARCHAR(30) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    qty INT NOT NULL,
    price DECIMAL(10,2) NOT NULL
)");

// People who can log in
mysqli_query($connection, "CREATE TABLE IF NOT EXISTS users (
    username VARCHAR(30) PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL
)");

// History of every stock change
mysqli_query($connection, "CREATE TABLE IF NOT EXISTS movements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(30) NOT NULL,
    type VARCHAR(3) NOT NULL,
    amount INT NOT NULL,
    username VARCHAR(30) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Add the default accounts only when there are no users yet
$count = mysqli_fetch_row(mysqli_query($connection, "SELECT COUNT(*) FROM users"));
if ($count[0] == 0) {
    $accounts = array("manager" => "manager", "staff1" => "staff", "staff2" => "staff",
                      "staff3" => "staff", "staff4" => "staff");
    $stmt = mysqli_prepare($connection, "INSERT IGNORE INTO users VALUES (?, ?, ?)");
    foreach ($accounts as $username => $role) {
        // Default password is the username followed by 123. Only the hash is stored.
        $hash = password_hash($username . "123", PASSWORD_DEFAULT);
        mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $role);
        mysqli_stmt_execute($stmt);
    }
}
?>
