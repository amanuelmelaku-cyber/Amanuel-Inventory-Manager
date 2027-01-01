<?php
require "auth.php";
require_manager(); // checked on the server, not just by hiding the button

// Delete the chosen item (its history is kept)
if (isset($_POST['sku'])) {
    $sku = $_POST['sku'];
    $stmt = mysqli_prepare($connection, "DELETE FROM items WHERE sku = ?");
    mysqli_stmt_bind_param($stmt, "s", $sku);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?msg=deleted");
        exit();
    }
    echo "Error in deleting data: " . mysqli_error($connection);
} else {
    header("Location: index.php");
}
?>
