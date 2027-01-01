<?php
require "auth.php";
require "validate.php";
require_manager(); // only the manager edits items

// Load the item being edited
$sku = isset($_GET['sku']) ? $_GET['sku'] : "";
$stmt = mysqli_prepare($connection, "SELECT name, qty, price FROM items WHERE sku = ?");
mysqli_stmt_bind_param($stmt, "s", $sku);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $name, $qty, $price);
if (!mysqli_stmt_fetch($stmt)) {
    header("Location: index.php?error=" . urlencode("Item not found."));
    exit();
}
mysqli_stmt_close($stmt);

// Save changes (quantity only changes through stock movements)
$error = "";
if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $error = validate_item($sku, $name, $qty, $price);

    if ($error === "") {
        $stmt = mysqli_prepare($connection, "UPDATE items SET name = ?, price = ? WHERE sku = ?");
        mysqli_stmt_bind_param($stmt, "sds", $name, $price, $sku);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?msg=updated");
            exit();
        }
        $error = "Could not update the item.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Item</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="navbar"><h1>Inventory Manager</h1></header>
  <main class="container">
    <section class="form-section">
      <h2>Edit item <?php echo htmlspecialchars($sku); ?></h2>
      <form class="item-form" method="POST">
        <label>Item name
          <input type="text" name="name" maxlength="100" value="<?php echo htmlspecialchars($name); ?>" required />
        </label>
        <label>Unit price ($)
          <input type="number" name="price" min="0" step="0.01" value="<?php echo htmlspecialchars($price); ?>" required />
        </label>
        <button type="submit" name="update">Save changes</button>
      </form>
      <?php if ($error !== "") { ?>
        <p class="error-text"><?php echo htmlspecialchars($error); ?></p>
      <?php } ?>
      <p><a href="index.php">Cancel</a></p>
    </section>
  </main>
</body>
</html>
