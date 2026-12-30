var validCategories = ["all", "science", "technology", "fiction", "history"];
var form = document.getElementById("search-section");
var bookList = document.getElementById("book-list");

/* ---------- validation (first check, PHP checks again) ---------- */

function showError(inputId, errorId, message) {
  document.getElementById(errorId).textContent = message;
  document.getElementById(inputId).className = "invalid";
}

function clearErrors() {
  document.getElementById("searchError").textContent = "";
  document.getElementById("categoryError").textContent = "";
  document.getElementById("searchBox").className = "";
  document.getElementById("categoryFilter").className = "";
}

function validateSearchText(text) {
  var badChars = "<>@#$%^*=+{}[]|~`";

  if (text.length == 0) {
    return true;
  }
  if (text.length < 2) {
    showError("searchBox", "searchError", "Please enter at least 2 characters.");
    return false;
  }
  for (var i = 0; i < text.length; i++) {
    if (badChars.indexOf(text.charAt(i)) != -1) {
      showError("searchBox", "searchError", "Symbols like < > @ # $ are not allowed.");
      return false;
    }
  }
  return true;
}

function validateCategory(category) {
  // empty means "All"
  if (category == "" || validCategories.indexOf(category) != -1) {
    return true;
  }
  showError("categoryFilter", "categoryError",
            "Choose one of: All, Science, Technology, Fiction, History.");
  return false;
}

/* ---------- AJAX ---------- */

// A reusable AJAX request that expects JSON.
function requestJSON(method, url, body, onSuccess, onError) {
  var xhr = new XMLHttpRequest();
  xhr.open(method, url, true);
  if (method == "POST") {
    xhr.setRequestHeader("Content-Type", "application/json");
    xhr.setRequestHeader("X-CSRF-Token",
      document.querySelector('meta[name="csrf-token"]').content);
  }
  xhr.onload = function () {
    var data;
    try { data = JSON.parse(xhr.responseText); }
    catch (error) { onError(); return; }
    onSuccess(data);
  };
  xhr.onerror = onError;
  xhr.send(body);
}

function serverFailed() {
  showMessage("Could not reach the server. Please try again.", false);
}

function searchBooks() {
  clearErrors();

  var text = document.getElementById("searchBox").value.trim();
  var category = document.getElementById("categoryFilter").value.trim().toLowerCase();

  var textOk = validateSearchText(text);
  var categoryOk = validateCategory(category);
  if (!textOk || !categoryOk) {
    return;
  }

  var url = "../Controller/catalogueSearch.php?searchBox=" + encodeURIComponent(text) +
    "&categoryFilter=" + encodeURIComponent(category) +
    "&availableOnly=" + (document.getElementById("availableOnly").checked ? "1" : "0");

  requestJSON("GET", url, null, function (data) {
    if (data.books) {
      showBooks(data.books);
      return;
    }
    if (data.errors && data.errors.searchBox) {
      showError("searchBox", "searchError", data.errors.searchBox);
    }
    if (data.errors && data.errors.categoryFilter) {
      showError("categoryFilter", "categoryError", data.errors.categoryFilter);
    }
  }, serverFailed);
}

// textContent is used (not innerHTML), so database text cannot run as script.
function addText(parent, tag, text, className) {
  var element = document.createElement(tag);
  element.textContent = text;
  if (className) {
    element.className = className;
  }
  parent.appendChild(element);
  return element;
}

function addDetail(paragraph, label, value, className) {
  addText(paragraph, "b", label + ":");
  paragraph.append(" ");
  addText(paragraph, "span", value, className);
  paragraph.appendChild(document.createElement("br"));
}

function makeCard(book) {
  var free = book.status == "available";

  var card = document.createElement("div");
  card.className = free ? "book-card" : "book-card is-borrowed";
  card.dataset.id = book.id;

  var image = document.createElement("img");
  image.src = "../assets/images/" + book.cover;
  image.alt = "Cover of " + book.title;
  image.width = 120;
  image.height = 160;
  card.appendChild(image);

  addText(card, "h4", book.title);

  var details = addText(card, "p", "");
  addDetail(details, "Author", book.author);
  addDetail(details, "Category", book.category, "category");
  addDetail(details, "Status", free ? "Available" : "Borrowed", "status " + book.status);

  addText(addText(card, "p", ""), "i", book.description);

  var link = addText(card, "a", "View Details");
  link.href = "../View/catalogueDetails.php?id=" + book.id;

  var button = addText(card, "button", free ? "Borrow" : "Not Available", "borrow-btn");
  button.type = "button";
  button.disabled = !free;

  return card;
}

function showBooks(books) {
  bookList.querySelectorAll(".book-card").forEach(function (card) {
    card.remove();
  });

  var noResults = document.getElementById("noResults");
  books.forEach(function (book) {
    bookList.insertBefore(makeCard(book), noResults);
  });
  noResults.className = books.length == 0 ? "show" : "";

  var available = books.filter(function (book) {
    return book.status == "available";
  }).length;

  document.getElementById("totalBooks").textContent = books.length;
  document.getElementById("availableBooks").textContent = available;
  document.getElementById("borrowedBooks").textContent = books.length - available;
}

/* ---------- AJAX borrow: send JSON to the API ---------- */

function showMessage(text, success) {
  var box = document.getElementById("message");
  box.textContent = text;
  box.className = success ? "flash" : "flash error";
  box.hidden = false;
}

function borrowBook(bookId) {
  requestJSON("POST", "../Controller/catalogueBorrow.php", JSON.stringify({ bookId: bookId }),
    function (data) {
      showMessage(data.message, data.success);
      if (data.success) {
        searchBooks();   // reload the list and the summary
      }
    }, serverFailed);
}

/* ---------- events (catalogue page only) ---------- */

if (form) {
  form.addEventListener("submit", function (event) {
    event.preventDefault();   // stay on the page and use AJAX
    searchBooks();
  });

  document.getElementById("availableOnly").addEventListener("change", searchBooks);

  document.getElementById("resetBtn").addEventListener("click", function () {
    document.getElementById("searchBox").value = "";
    document.getElementById("categoryFilter").value = "";
    document.getElementById("availableOnly").checked = false;
    document.getElementById("message").hidden = true;
    searchBooks();
  });

  bookList.addEventListener("click", function (event) {
    if (event.target.classList.contains("borrow-btn")) {
      borrowBook(Number(event.target.closest(".book-card").dataset.id));
    }
  });
}
