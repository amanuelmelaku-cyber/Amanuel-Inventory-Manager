// Live search: show only rows whose SKU or name matches
const searchInput = document.getElementById("search-input");
const tableBody = document.getElementById("inventory-body");
const emptyMessage = document.getElementById("empty-message");

searchInput.addEventListener("input", function () {
  const searchText = searchInput.value.trim().toLowerCase();
  let visible = 0;

  for (const row of tableBody.querySelectorAll("tr")) {
    const skuText = row.children[0].textContent.toLowerCase();
    const nameText = row.children[1].textContent.toLowerCase();
    const match = skuText.includes(searchText) || nameText.includes(searchText);
    row.style.display = match ? "" : "none";
    if (match) visible++;
  }

  emptyMessage.hidden = visible > 0;
});
