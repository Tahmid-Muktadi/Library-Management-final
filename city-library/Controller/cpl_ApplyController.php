<?php
include_once __DIR__ . "/cpl_session.php";
include_once __DIR__ . "/cpl_validation.php";
include_once __DIR__ . "/../Model/cpl_Application.php";

requireMember();
checkPost("../View/cpl_apply.php");

$title = post("title");
$book_code = post("book_code");

$error = validateApplication($title, $book_code);

if ($error === "" && hasOpenApplication($conn, $_SESSION["user_id"], $book_code)) {
    $error = "You already have an open application for this book.";
}

if ($error !== "") {
    redirectWith("../View/cpl_apply.php", "error", $error);
}

$id = createApplication($conn, $_SESSION["user_id"], $title, $book_code, getToday($conn));

redirectWith("../View/cpl_apply.php", "ok", "Application " . applicationNo($id) . " sent. Check My Notices for your token after approval.");
?>
