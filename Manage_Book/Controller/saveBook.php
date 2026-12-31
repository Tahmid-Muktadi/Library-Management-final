<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/Book.php";
$id = (int) textInput($_POST, "id");
$book = [];
foreach (["title", "author", "category", "isbn", "status"] as $key) { $book[$key] = textInput($_POST, $key); }

$errors = [];
if ($book["title"] === "" || strlen($book["title"]) > 150) { $errors["title"] = "Boi er name dewa dorkar (max 150)."; }
if ($book["author"] === "" || strlen($book["author"]) > 100) { $errors["author"] = "Author er name dewa dorkar (max 100)."; }
if (!preg_match("/^[0-9-]{0,20}$/", $book["isbn"])) { $errors["isbn"] = "ISBN e shudhu number ar - dao."; }
if (!in_array($book["category"], $categories, true) || !in_array($book["status"], ["Available", "Issued"], true)) {
    die("Invalid category or status.");
}

if ($errors) { require __DIR__ . "/../View/add-book.php"; exit; }

if ($id) { updateBook($id, $book); } else { addBook($book); }
go("index.php");
