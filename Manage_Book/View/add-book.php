<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
require_once __DIR__ . "/../Model/Book.php";
$id = $id ?? (int) ($_GET["id"] ?? 0);
$errors = $errors ?? [];
if (!isset($book)) {
    $book = $id ? getBook($id) : ["title" => "", "author" => "", "category" => "Novel", "isbn" => "", "status" => "Available"];
}
if (!$book) { die("Book not found."); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Book - Add Book</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <header><div class="bar">
    <h1>Manage Book</h1>
    <nav><a href="../View/index.php">Manage Books</a><a class="active" href="../View/add-book.php">Add Book</a>
    <form action="../Controller/logout.php" method="post"><?= csrfField() ?><button class="btn small ghost">Logout</button></form></nav>
  </div></header>

  <main>
    <div class="card">
      <h2 id="formTitle" style="margin-top:0"><?= $id ? "Edit book" : "Add a new book" ?></h2>
      <form id="bookForm" action="../Controller/saveBook.php" method="post" novalidate>
        <?= csrfField() ?><input type="hidden" name="id" value="<?= e($id) ?>">
        <label>Title <input name="title" type="text" value="<?= e($book["title"]) ?>"><span class="err" id="titleErr"><?= e($errors["title"] ?? "") ?></span></label>
        <label>Author <input name="author" type="text" value="<?= e($book["author"]) ?>"><span class="err" id="authorErr"><?= e($errors["author"] ?? "") ?></span></label>
        <label>Category
          <select name="category">
          <?php foreach ($categories as $c) { ?><option <?= $c === $book["category"] ? "selected" : "" ?>><?= $c ?></option><?php } ?>
          </select>
        </label>
        <label>ISBN <input name="isbn" type="text" value="<?= e($book["isbn"]) ?>"><span class="err"><?= e($errors["isbn"] ?? "") ?></span></label>
        <label>Status
          <select name="status"><?php foreach (["Available", "Issued"] as $st) { ?><option <?= $st === $book["status"] ? "selected" : "" ?>><?= $st ?></option><?php } ?></select>
        </label>
        <div class="actions">
          <button class="btn" id="saveBtn" type="submit"><?= $id ? "Update book" : "Save book" ?></button>
          <a class="btn ghost" href="../View/index.php">Cancel</a>
        </div>
      </form>
    </div>
  </main>

  <script src="../assets/form.js"></script>
</body>
</html>