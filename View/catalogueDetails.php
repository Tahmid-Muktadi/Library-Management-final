<?php
require_once __DIR__ . "/../catalogueAuth.php";
require_once __DIR__ . "/../Model/catalogueBook.php";
$id = filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
$book = ($id && $id > 0) ? getBook($id) : null;
if (!$book) { http_response_code(404); }
require __DIR__ . "/catalogueHeader.php";
?>
<div class="form-box">
    <?php if ($book) { ?>
        <h2><?= e($book["title"]) ?></h2>
        <p><img src="../assets/images/<?= e($book["cover"]) ?>"
            alt="Cover of <?= e($book["title"]) ?>" width="160"></p>
        <p><b>Author:</b> <?= e($book["author"]) ?></p>
        <p><b>Category:</b> <?= e($book["category"]) ?></p>
        <p><b>Status:</b> <?= e(ucfirst($book["status"])) ?></p>
        <p><b>First published:</b> <?= e($book["published_year"] ?? "Not added") ?></p>
        <p><b>Original language:</b> <?= e($book["language"] ?? "Not added") ?></p>
        <p><b>Shelf:</b> <?= e($book["shelf"] ?? "Not added") ?></p>
        <p><i><?= e($book["description"]) ?></i></p>
        <h3>About this book</h3>
        <p><?= e($book["about"] ?? "Not added") ?></p>
    <?php } else { ?>
        <h2>Book not found</h2>
    <?php } ?>
    <p><a href="../View/catalogueBooks.php">&larr; Back to catalogue</a></p>
</div>
<?php require __DIR__ . "/catalogueFooter.php"; ?>
