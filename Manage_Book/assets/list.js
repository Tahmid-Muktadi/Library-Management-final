const rows = document.querySelectorAll("#bookBody tr");
const searchInput = document.getElementById("search");
const statusFilter = document.getElementById("statusFilter");
const emptyMsg = document.getElementById("empty");

function filterBooks() {
  const q = searchInput.value.trim().toLowerCase();
  const st = statusFilter.value;
  let shown = 0;
  rows.forEach(function (row) {
    // prothom 3 column: title, author, category
    const text = [0, 1, 2].map(i => row.cells[i].textContent).join(" ").toLowerCase();
    const match = text.includes(q) && (st === "All" || row.dataset.status === st);
    row.hidden = !match;
    if (match) shown++;
  });
  emptyMsg.hidden = shown > 0;
}

document.querySelectorAll("[data-confirm]").forEach(function (button) {
  button.addEventListener("click", function (e) {
    if (!confirm("Are you sure you want to delete this book?")) e.preventDefault();
  });
});

searchInput.addEventListener("input", filterBooks);
statusFilter.addEventListener("change", filterBooks);
filterBooks();
