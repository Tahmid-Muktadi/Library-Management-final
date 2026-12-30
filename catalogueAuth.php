<?php
session_name("LibraryManagementSession");
session_set_cookie_params([
    "path" => "/LibraryManagement/",
    "httponly" => true, "samesite" => "Lax"
]);
session_start();

header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Content-Security-Policy: default-src 'self'");

function csrfToken() {
    if (!isset($_SESSION["CsrfToken"])) {
        $_SESSION["CsrfToken"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["CsrfToken"];
}

function validCsrf($token) {
    return is_string($token) && hash_equals(csrfToken(), $token);
}

function checkCsrf() {
    if (!validCsrf($_POST["csrf"] ?? "")) {
        http_response_code(403);
        die("Invalid form request. Reload the page and try again.");
    }
}

function postOnly() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit("POST required.");
    }
    checkCsrf();
}

function textInput($source, $key) {
    $value = $source[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function setRememberCookie($value, $expires) {
    setcookie("RememberMe", $value, [
        "expires" => $expires, "path" => "/LibraryManagement/",
        "httponly" => true, "samesite" => "Lax",
        "secure" => !empty($_SERVER["HTTPS"])
    ]);
}

function startLogin($account) {
    session_regenerate_id(true);
    $_SESSION = [];
    $_SESSION["LoggedInId"] = $account["id"];
    $_SESSION["LoggedInName"] = $account["name"];
}

// If the session has ended but the "Remember me" cookie is valid, log in again.
$rememberToken = textInput($_COOKIE, "RememberMe");
if (!isset($_SESSION["LoggedInId"]) && $rememberToken !== "") {
    require_once __DIR__ . "/Model/catalogueUser.php";
    $account = findUserByToken(hash("sha256", $rememberToken));
    if ($account) {
        startLogin($account);
    }
}
