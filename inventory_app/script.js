const searchInput = document.getElementById("search-input");
const tableBody = document.getElementById("inventory-body");
const themeToggle = document.getElementById("theme-toggle");

// Apply saved theme on page load
if (localStorage.getItem("theme") === "dark") {
  document.body.classList.add("dark-mode");
  if (themeToggle) themeToggle.textContent = "Light Mode";
}

// Toggle dark mode on click
if (themeToggle) {
  themeToggle.addEventListener("click", function () {
    document.body.classList.toggle("dark-mode");
    const isDark = document.body.classList.contains("dark-mode");
    localStorage.setItem("theme", isDark ? "dark" : "light");
    themeToggle.textContent = isDark ? "Light Mode" : "Dark Mode";
  });
}

// Table search filter
if (searchInput && tableBody) {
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
}