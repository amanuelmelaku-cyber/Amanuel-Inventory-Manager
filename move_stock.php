<?php
require "auth.php"; // staff and manager can both record movements

if (isset($_POST['sku'], $_POST['type'], $_POST['amount'])) {
    $sku = $_POST['sku'];
    $type = $_POST['type'] === "out" ? "out" : "in";
    $amount = (int)$_POST['amount'];

    if ($amount < 1 || $amount > 1000000) {
        header("Location: index.php?error=" . urlencode("Enter an amount from 1 to 1000000."));
        exit();
    }

    // A transaction saves the new quantity and the history together
    mysqli_begin_transaction($connection);

    if ($type === "out") {
        // Only subtract if there is enough stock
        $stmt = mysqli_prepare($connection, "UPDATE items SET qty = qty - ? WHERE sku = ? AND qty >= ?");
        mysqli_stmt_bind_param($stmt, "isi", $amount, $sku, $amount);
    } else {
        $stmt = mysqli_prepare($connection, "UPDATE items SET qty = qty + ? WHERE sku = ?");
        mysqli_stmt_bind_param($stmt, "is", $amount, $sku);
    }
    mysqli_stmt_execute($stmt);

    // No row changed: not enough stock, or the item is gone
    if (mysqli_stmt_affected_rows($stmt) !== 1) {
        mysqli_rollback($connection);
        header("Location: index.php?error=" . urlencode("Not enough stock, or item not found."));
        exit();
    }

    $log = mysqli_prepare($connection, "INSERT INTO movements (sku, type, amount, username) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($log, "ssis", $sku, $type, $amount, $_SESSION['username']);
    mysqli_stmt_execute($log);
    mysqli_commit($connection);
    header("Location: index.php?msg=moved");
    exit();
}
header("Location: index.php");
?>
