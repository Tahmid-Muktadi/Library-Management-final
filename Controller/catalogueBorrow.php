<?php
require_once __DIR__ . "/../catalogueAuth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

function reply($status, $success, $message) {
    http_response_code($status);
    echo json_encode(["success" => $success, "message" => $message]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") { reply(405, false, "POST required."); }
if (!isset($_SESSION["LoggedInId"])) { reply(401, false, "Please log in to borrow a book."); }
if (!validCsrf($_SERVER["HTTP_X_CSRF_TOKEN"] ?? "")) {
    reply(403, false, "Invalid request. Reload the page.");
}

require_once __DIR__ . "/../Model/catalogueBook.php";
$data = json_decode(file_get_contents("php://input"), true);
$id = filter_var($data["bookId"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { reply(422, false, "Invalid book."); }
if (!borrowBook($id, $_SESSION["LoggedInId"])) {
    reply(409, false, "This book is not available.");
}
reply(200, true, "Book borrowed successfully.");
