<?php
require_once __DIR__ . "/../catalogueAuth.php";
require_once __DIR__ . "/../Controller/catalogueValidateSearch.php";
require_once __DIR__ . "/../Model/catalogueBook.php";
$input = validateSearch($_GET);
$errors = $input["errors"];
// If the input is wrong, show the errors and the full list.
$books = empty($errors)
    ? getBooks($input["searchBox"], $input["categoryFilter"], $input["availableOnly"])
    : getBooks();
$available = count(array_filter($books, fn($book) => $book["status"] === "available"));
require __DIR__ . "/catalogueHeader.php";
?>
  <div id="page-title">
    <h2>Book Catalogue</h2>
    <p>
      Browse the <b>complete collection</b> of our library. Search by
      <i>title</i> or <i>author</i>, and filter books by <b><i>category</i></b>
      to see whether a book is available or currently borrowed.
    </p>
  </div>

  <!-- A normal GET form, so PHP validation also works without JavaScript -->
  <form id="search-section" method="get" action="../View/catalogueBooks.php" novalidate>
    <h3>Search Books</h3>

    <label for="searchBox">Search (title or author):</label>
    <input type="text" id="searchBox" name="searchBox" placeholder="e.g. Clean Code or Robert Martin"
           value="<?= e($input['searchBox']) ?>">
    <span id="searchError" class="error-msg"><?= e($errors['searchBox'] ?? '') ?></span>

    <label for="categoryFilter">Category:</label>
    <input type="text" id="categoryFilter" name="categoryFilter" list="categories" placeholder="Select a category"
           value="<?= e(ucfirst($input['categoryFilter'])) ?>">
    <span id="categoryError" class="error-msg"><?= e($errors['categoryFilter'] ?? '') ?></span>
    <datalist id="categories">
      <option value="All">
      <option value="Science">
      <option value="Technology">
      <option value="Fiction">
      <option value="History">
    </datalist>

    <label>
      <input type="checkbox" id="availableOnly" name="availableOnly" value="1"
             <?= $input['availableOnly'] ? 'checked' : '' ?>>
      Show available books only
    </label>

    <button type="submit" id="searchBtn">Search</button>
    <button type="button" id="resetBtn">Reset</button>
  </form>

  <hr>

  <div id="summary">
    <h3>Catalogue Summary</h3>
    <p>
      Total Books: <span id="totalBooks"><?= count($books) ?></span> &nbsp;|&nbsp;
      Available: <span id="availableBooks"><?= $available ?></span> &nbsp;|&nbsp;
      Borrowed: <span id="borrowedBooks"><?= count($books) - $available ?></span>
    </p>
  </div>

  <div id="message" class="flash" hidden></div>

  <hr>

  <div id="book-list">
    <h3>Books</h3>

    <?php foreach ($books as $book) { $isFree = $book['status'] === 'available'; ?>
      <div class="book-card <?= $isFree ? '' : 'is-borrowed' ?>" data-id="<?= (int) $book['id'] ?>">
        <img src="../assets/images/<?= e($book['cover']) ?>" alt="Cover of <?= e($book['title']) ?>" width="120" height="160">
        <h4><?= e($book['title']) ?></h4>
        <p>
          <b>Author:</b> <span><?= e($book['author']) ?></span><br>
          <b>Category:</b> <span class="category"><?= e($book['category']) ?></span><br>
          <b>Status:</b> <span class="status <?= e($book['status']) ?>"><?= $isFree ? 'Available' : 'Borrowed' ?></span>
        </p>
        <p><i><?= e($book['description']) ?></i></p>
        <a href="../View/catalogueDetails.php?id=<?= (int) $book['id'] ?>">View Details</a>
        <button type="button" class="borrow-btn" <?= $isFree ? '' : 'disabled' ?>><?= $isFree ? 'Borrow' : 'Not Available' ?></button>
      </div>
    <?php } ?>

    <p id="noResults" class="<?= $books ? '' : 'show' ?>">No books found. Try a different search.</p>
  </div>
<?php require __DIR__ . "/catalogueFooter.php"; ?>
