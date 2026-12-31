const searchInput = document.getElementById("search-input");
const tableBody = document.getElementById("inventory-body");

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