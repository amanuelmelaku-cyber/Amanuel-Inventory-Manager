const form = document.getElementById("inventory-form");
const tableBody = document.getElementById("inventory-body");
const errorMessage = document.getElementById("error-message");
const totalItemsEl = document.getElementById("total-items");
const lowStockEl = document.getElementById("low-stock-count");
const searchInput = document.getElementById("search-input");

// Reusable function to recount Total Items and Low Stock
function updateStats() {
  const rows = tableBody.querySelectorAll("tr");
  totalItemsEl.textContent = rows.length;

  let lowStockCount = 0;
  for (let i = 0; i < rows.length; i++) {
    const rowQty = parseInt(rows[i].children[2].textContent, 10);
    if (rowQty < 5) {
      lowStockCount++;
    }
  }
  lowStockEl.textContent = lowStockCount;
}

// 1. Add Item with Duplicate SKU Validation
form.addEventListener("submit", function (event) {
  event.preventDefault();
  errorMessage.textContent = "";

  const sku = document.getElementById("item-sku").value.trim().toUpperCase();
  const name = document.getElementById("item-name").value.trim();
  const qty = parseInt(document.getElementById("item-qty").value, 10);
  const price = parseFloat(document.getElementById("item-price").value);

  // Check if SKU already exists
  const rows = tableBody.querySelectorAll("tr");
  for (let i = 0; i < rows.length; i++) {
    const existingSku = rows[i].children[0].textContent.trim().toUpperCase();
    if (existingSku === sku) {
      errorMessage.textContent = "Error: An item with SKU " + sku + " already exists.";
      return;
    }
  }

  // Create and add the new row with a Delete button
  const newRow = document.createElement("tr");
  newRow.innerHTML =
    "<td>" + sku + "</td>" +
    "<td>" + name + "</td>" +
    "<td>" + qty + "</td>" +
    "<td>$" + price.toFixed(2) + "</td>" +
    '<td><button class="delete-btn" onclick="deleteRow(this)">Delete</button></td>';

  tableBody.appendChild(newRow);
  updateStats();
  form.reset();
});

// 2. Delete Item Function
function deleteRow(button) {
  const row = button.closest("tr");
  row.remove();
  updateStats();
}

// 3. Search Item Function
searchInput.addEventListener("keyup", function () {
  const searchText = searchInput.value.trim().toLowerCase();
  const rows = tableBody.querySelectorAll("tr");

  for (let i = 0; i < rows.length; i++) {
    const skuText = rows[i].children[0].textContent.toLowerCase();
    const nameText = rows[i].children[1].textContent.toLowerCase();

    if (skuText.includes(searchText) || nameText.includes(searchText)) {
      rows[i].style.display = "";
    } else {
      rows[i].style.display = "none";
    }
  }
});