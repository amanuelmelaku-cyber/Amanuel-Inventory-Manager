<?php
require "auth.php"; // login required

// Read all items and work out the summary figures

$result = mysqli_query($connection, "SELECT * FROM items ORDER BY sku ASC");

$rows = array();
$low_stock_count = 0;
$total_value = 0;

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
        $total_value += $row['qty'] * $row['price'];
        if ((int)$row['qty'] < 5) {
            $low_stock_count++;
        }
    }
}

$messages = array("added" => "Item added.", "updated" => "Item updated.", "deleted" => "Item deleted.", "moved" => "Stock movement recorded.");

// Latest 20 stock movements
$history = mysqli_query($connection, "SELECT * FROM movements ORDER BY id DESC LIMIT 20");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inventory Management System</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="navbar">
    <h1>Inventory Manager</h1>
    <span class="version-badge">Logged in as <?php echo htmlspecialchars($_SESSION['username']); ?> <a href="logout.php">Log out</a></span>
  </header>

  <main class="container">
    <?php if (isset($_GET['msg'], $messages[$_GET['msg']])) { ?>
      <p class="success-text"><?php echo $messages[$_GET['msg']]; ?></p>
    <?php } ?>

    <!-- Summary cards -->
    <section class="stats-grid">
      <div class="card"><h3>Total Items</h3><p><?php echo count($rows); ?></p></div>
      <div class="card"><h3>Low Stock Alerts</h3><p><?php echo $low_stock_count; ?></p></div>
      <div class="card"><h3>Total Stock Value</h3><p>$<?php echo number_format($total_value, 2); ?></p></div>
    </section>

    <!-- Manager only: add a new item -->
    <?php if ($is_manager) { ?>
    <section class="form-section">
      <h2>Add New Item</h2>
      <form class="item-form" action="add_item.php" method="POST">
        <input type="text" name="sku" placeholder="SKU (e.g. ITM-003)" maxlength="30" required />
        <input type="text" name="name" placeholder="Item Name" maxlength="100" required />
        <input type="number" name="qty" placeholder="Quantity" min="0" required />
        <input type="number" name="price" placeholder="Unit Price ($)" step="0.01" min="0" required />
        <button type="submit" name="add">Add Item</button>
      </form>
      <?php if (isset($_GET['error'])) { ?>
        <p class="error-text"><?php echo htmlspecialchars($_GET['error']); ?></p>
      <?php } ?>
    </section>

    <?php } elseif (isset($_GET['error'])) { ?>
      <p class="error-text"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php } ?>

    <!-- Stock list with search -->
    <section class="table-section">
      <div class="table-header">
        <h2>Stock List</h2>
        <input type="text" id="search-input" placeholder="Search by SKU or Name..." />
      </div>
      <table>
        <thead>
          <tr><th>SKU</th><th>Item Name</th><th>Quantity</th><th>Unit Price</th><th>Stock in / out</th><?php if ($is_manager) { ?><th>Manage</th><?php } ?></tr>
        </thead>
        <tbody id="inventory-body">
          <?php foreach ($rows as $row) { ?>
            <tr class="<?php echo $row['qty'] < 5 ? 'low-stock' : ''; ?>">
              <td><?php echo htmlspecialchars($row['sku']); ?></td>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo (int)$row['qty']; ?></td>
              <td>$<?php echo number_format((float)$row['price'], 2); ?></td>
              <!-- Everyone: record a stock movement -->
              <td>
                <form class="actions" action="move_stock.php" method="POST">
                  <input type="hidden" name="sku" value="<?php echo htmlspecialchars($row['sku']); ?>" />
                  <input type="number" name="amount" class="amount" min="1" max="1000000" placeholder="Qty" required />
                  <button type="submit" name="type" value="in">In</button>
                  <button type="submit" name="type" value="out">Out</button>
                </form>
              </td>
              <!-- Manager only: edit or delete -->
              <?php if ($is_manager) { ?>
              <td class="actions">
                <a href="edit_item.php?sku=<?php echo urlencode($row['sku']); ?>">Edit</a>
                <form action="delete_item.php" method="POST" onsubmit="return confirm('Delete this item?');">
                  <input type="hidden" name="sku" value="<?php echo htmlspecialchars($row['sku']); ?>" />
                  <button type="submit" class="delete-btn">Delete</button>
                </form>
              </td>
              <?php } ?>
            </tr>
          <?php } ?>
        </tbody>
      </table>
      <p id="empty-message" <?php if (count($rows) > 0) echo "hidden"; ?>>No items found.</p>
    </section>

    <!-- Movement history: who changed what, and when -->
    <section class="table-section">
      <h2>Recent movements</h2>
      <table>
        <thead><tr><th>When</th><th>SKU</th><th>Type</th><th>Amount</th><th>By</th></tr></thead>
        <tbody>
          <?php while ($m = mysqli_fetch_assoc($history)) { ?>
            <tr>
              <td><?php echo htmlspecialchars($m['created_at']); ?></td>
              <td><?php echo htmlspecialchars($m['sku']); ?></td>
              <td><?php echo $m['type'] === "in" ? "Stock in" : "Stock out"; ?></td>
              <td><?php echo (int)$m['amount']; ?></td>
              <td><?php echo htmlspecialchars($m['username']); ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </section>
  </main>

  <script src="script.js"></script>
</body>
</html>
