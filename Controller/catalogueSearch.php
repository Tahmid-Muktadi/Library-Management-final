<?php
require_once __DIR__ . "/../catalogueAuth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");
require_once __DIR__ . "/catalogueValidateSearch.php";
require_once __DIR__ . "/../Model/catalogueBook.php";

$input = validateSearch($_GET);
if (!empty($input["errors"])) {
    http_response_code(422);
    echo json_encode(["errors" => $input["errors"]]);
    exit;
}
echo json_encode(["books" => getBooks($input["searchBox"],
    $input["categoryFilter"], $input["availableOnly"])]);
