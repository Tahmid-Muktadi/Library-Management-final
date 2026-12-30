<?php
// Session, cookie and security helpers. Every page includes this file.
include_once __DIR__ . "/../Model/cpl_Member.php";

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
    session_start();
}

// "Remember me": if the cookie is correct, sign the member in again.
if (!isset($_SESSION["user_id"]) && !isset($_SESSION["staff_user"]) && isset($_COOKIE["remember_me"])) {
    $parts = explode(":", (string) $_COOKIE["remember_me"]);
    if (count($parts) === 2) {
        $member = getMemberById($conn, (int) $parts[0]);
        if ($member && $member["remember_token"] !== null
            && hash_equals($member["remember_token"], hash("sha256", $parts[1]))) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $member["id"];
            $_SESSION["user_name"] = $member["fullname"];
        }
    }
}

// Member pages
function requireMember() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: ../View/cpl_login.php");
        exit();
    }
}

// Staff pages
function requireStaff() {
    if (!isset($_SESSION["staff_user"])) {
        header("Location: ../View/cpl_stafflogin.php");
        exit();
    }
}

// Escape text before showing it in HTML (stops XSS)
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}

// A POST value as trimmed text
function post($name) {
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim($_POST[$name]) : "";
}

// CSRF token: proves the form came from our own page
function csrfField() {
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION["csrf"] . '">';
}

// Stop anything that is not a real form submit
function checkPost($backTo) {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: $backTo");
        exit();
    }
    if (empty($_SESSION["csrf"]) || !hash_equals($_SESSION["csrf"], post("csrf"))) {
        redirectWith($backTo, "error", "Session expired. Please try again.");
    }
}

// Save a message, then go to another page
function redirectWith($page, $type, $text) {
    $_SESSION["flash"] = ["type" => $type, "text" => $text];
    header("Location: $page");
    exit();
}

// Show the saved message one time
function showMessage() {
    $type = $_SESSION["flash"]["type"] ?? "";
    $text = $_SESSION["flash"]["text"] ?? "";
    unset($_SESSION["flash"]);
    echo '<p id="msg" role="status" data-state="' . e($type) . '">' . e($text) . '</p>';
}
?>
