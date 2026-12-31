<?php
require_once __DIR__ . "/../auth.php";
postOnly();
$username = textInput($_POST, "username");

// Demo project tai ekta fixed librarian account
if ($username !== "admin" || textInput($_POST, "password") !== "admin123") {
    $_SESSION["Message"] = "Wrong username or password.";
    go("login.php");
}
session_regenerate_id(true);
$_SESSION["UserId"] = $username;

// 7 diner cookie; checkbox na dile muche jay
$expire = isset($_POST["remember"]) ? time() + 86400 * 7 : time() - 3600;
setcookie("RememberedUsername", $username, $expire, "/Manage_Book/", "", false, true);
go("index.php");
