<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/Book.php";
$id = (int) textInput($_POST, "id");
$action = textInput($_POST, "action");
if ($action === "delete") { deleteBook($id); }
if ($action === "toggle") { toggleStatus($id); }
go("index.php");
