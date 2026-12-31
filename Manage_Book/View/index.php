<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
require_once __DIR__ . "/../Model/Book.php";
$books = getBooks("", "All");
$issued = count(getBooks("", "Issued"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Book</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <header><div class="bar">
    <h1>Manage Book</h1>
    <nav><a class="active" href="index.php">Manage Books</a><a href="add-book.php">Add Book</a>
    <form action="../Controller/logout.php" method="post"><?= csrfField() ?><button class="btn small ghost">Logout</button></form></nav>
  </div></header>

  <main>
    <div class="stats">
      <div class="stat"><b><?= count($books) ?></b><span>Total books</span></div>
      <div class="stat ok"><b><?= count($books) - $issued ?></b><span>Available</span></div>
      <div class="stat warn"><b><?= $issued ?></b><span>Issued</span></div>
    </div>

    <div class="card">
      <div class="tools">
        <input id="search" type="search" placeholder="Search by title, author or category" aria-label="Search books">
        <select id="statusFilter" aria-label="Filter by status">
          <option>All</option><option>Available</option><option>Issued</option>
        </select>
        <a class="btn" href="add-book.php">Add book</a>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody id="bookBody">
          <?php foreach ($books as $b) { ?>
            <tr data-status="<?= e($b["status"]) ?>">
              <td><?= e($b["title"]) ?></td>
              <td><?= e($b["author"]) ?></td>
              <td><?= e($b["category"]) ?></td>
              <td><span class="badge <?= e($b["status"]) ?>"><?= e($b["status"]) ?></span></td>
              <td>
                <form action="../Controller/bookAction.php" method="post">
                  <?= csrfField() ?><input type="hidden" name="id" value="<?= e($b["id"]) ?>">
                  <button class="btn small" name="action" value="toggle"><?= $b["status"] === "Available" ? "Issue" : "Return" ?></button>
                  <a class="btn small ghost" href="add-book.php?id=<?= e($b["id"]) ?>">Edit</a>
                  <button class="btn small danger" name="action" value="delete" data-confirm>Delete</button>
                </form>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
      <p class="empty" id="empty" hidden>Kono boi paoa jayni. Notun boi add koro.</p>
    </div>
  </main>

  <script src="../assets/list.js"></script>
</body>
</html>