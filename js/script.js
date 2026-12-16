
let inventory = [
  { sku: "ITM-001", name: "Wireless Mouse", qty: 24, price: 19.99 },
  { sku: "ITM-002", name: "Mechanical Keyboard", qty: 4, price: 65.00 }
];

// DOM Elements
const form = document.getElementById("inventory-form");
const tableBody = document.getElementById("inventory-body");
const totalItemsEl = document.getElementById("total-items");
const lowStockEl = document.getElementById("low-stock-count");

// Render Table & Stats
function renderInventory() {
  tableBody.innerHTML = "";

  inventory.forEach((item, index) => {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td>${item.sku}</td>
      <td>${item.name}</td>
      <td>${item.qty}</td>
      <td>$${item.price.toFixed(2)}</td>
      <td>
        <button onclick="deleteItem(${index})">Delete</button>
        <!-- TODO: Add Edit / Restock buttons -->
      </td>
    `;
    tableBody.appendChild(row);
  });

  updateStats();
}

// Update Summary Cards
function updateStats() {
  totalItemsEl.textContent = inventory.length;
  const lowStockCount = inventory.filter(item => item.qty < 5).length;
  lowStockEl.textContent = lowStockCount;
}

// Handle Form Submit
form.addEventListener("submit", (e) => {
  e.preventDefault();

  const newItem = {
    name: document.getElementById("item-name").value.trim(),
    sku: document.getElementById("item-sku").value.trim(),
    qty: parseInt(document.getElementById("item-qty").value, 10),
    price: parseFloat(document.getElementById("item-price").value)
  };

  // TODO: Add duplicate SKU validation before pushing
  inventory.push(newItem);
  form.reset();
  renderInventory();
});

// Basic Delete Placeholder
function deleteItem(index) {
  inventory.splice(index, 1);
  renderInventory();
}

// Initialize App
renderInventory();