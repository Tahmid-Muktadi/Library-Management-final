const form = document.getElementById("bookForm");

form.addEventListener("submit", function (e) {
  const title = form.title.value.trim();
  const author = form.author.value.trim();
  document.getElementById("titleErr").textContent = title ? "" : "Book er name dewa dorkar.";
  document.getElementById("authorErr").textContent = author ? "" : "Author er name dewa dorkar.";
  if (!title || !author) e.preventDefault();
});
