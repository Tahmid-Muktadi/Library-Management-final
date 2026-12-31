<?php
session_name("ManageBookSession");
session_set_cookie_params(["path" => "/Manage_Book/", "httponly" => true, "samesite" => "Lax"]);
session_start();

$categories = ["Novel", "Poetry", "Science", "Technology", "History", "Other"];

function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8"); }
function textInput($source, $key) {
    $v = $source[$key] ?? "";
    return is_string($v) ? trim($v) : "";
}
function go($page) { header("Location: ../View/$page"); exit; }
function requireLogin() {
    if (!isset($_SESSION["UserId"])) { go("login.php"); }
}
function csrfToken() {
    if (!isset($_SESSION["Csrf"])) { $_SESSION["Csrf"] = bin2hex(random_bytes(32)); }
    return $_SESSION["Csrf"];
}
function csrfField() { return '<input type="hidden" name="csrf" value="' . csrfToken() . '">'; }
function postOnly() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST" ||
        !hash_equals(csrfToken(), textInput($_POST, "csrf"))) {
        http_response_code(403);
        die("Invalid request.");
    }
}
