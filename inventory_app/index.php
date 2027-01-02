<?php
require "conn.php";
mysqli_select_db($connection, "inventory_db");

$qry = "SELECT * FROM items ORDER BY sku ASC";
$result = mysqli_query($connection, $qry);

$total_items = 0;
$low_stock_count = 0;
$rows = array();

if ($result) {
    while ($row = mysqli_fetch_array($result)) {
        $rows[] = $row;
        $total_items++;
        if ((int)$row['qty'] < 5) {
            $low_stock_count++;
        }
    }
}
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
    <div class="nav-actions">
      <span class="version-badge">v2.0 (PHP + MySQL)</span>
      <button type="button" id="theme-toggle">Dark Mode</button>
    </div>
  </header>

  <main class="container">

    <!-- Summary Cards -->
    <section class="stats-grid">
      <div class="card">
        <h3>Total Items</h3>
        <p id="total-items"><?php echo $total_items; ?></p>
      </div>
      <div class="card">
        <h3>Low Stock Alerts</h3>
        <p id="low-stock-count"><?php echo $low_stock_count; ?></p>
      </div>
    </section>

    <!-- Add Item Form -->
    <section class="form-section">
      <h2>Add New Item</h2>
      <form action="add_item.php" method="POST">
        <input type="text" name="sku" placeholder="SKU (e.g. ITM-003)" required />
        <input type="text" name="name" placeholder="Item Name" required />
        <input type="number" name="qty" placeholder="Quantity" min="0" required />
        <input type="number" name="price" placeholder="Unit Price ($)" step="0.01" min="0" required />
        <button type="submit" name="add">Add Item</button>
      </form>
      <?php if (isset($_GET['error'])) { ?>
        <p class="error-text"><?php echo htmlspecialchars($_GET['error']); ?></p>
      <?php } ?>
    </section>

    <!-- Inventory Table with Search -->
    <section class="table-section">
      <div class="table-header">
        <h2>Stock List</h2>
        <input type="text" id="search-input" placeholder="Search by SKU or Name..." />
      </div>

      <table>
        <thead>
          <tr>
            <th>SKU</th>
            <th>Item Name</th>
            <th>Quantity</th>
            <th>Unit Price</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="inventory-body">
          <?php foreach ($rows as $row) { ?>
            <tr>
              <td><?php echo htmlspecialchars($row['sku']); ?></td>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo (int)$row['qty']; ?></td>
              <td>$<?php echo number_format((float)$row['price'], 2); ?></td>
              <td>
                <a class="delete-btn" href="delete_item.php?sku=<?php echo urlencode($row['sku']); ?>" onclick="return confirm('Delete this item?');">Delete</a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </section>

  </main>

  <script src="script.js"></script>
</body>
</html>