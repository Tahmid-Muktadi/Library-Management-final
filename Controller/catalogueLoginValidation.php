<?php
require_once __DIR__ . "/../catalogueAuth.php";
postOnly();
require_once __DIR__ . "/../Model/catalogueAuthentication.php";

$userEmail = textInput($_POST, "UserEmail");
$userPassword = $_POST["UserPassword"] ?? "";
$account = null;
if (filter_var($userEmail, FILTER_VALIDATE_EMAIL) && is_string($userPassword)) {
    $account = authenticateUser($userEmail, $userPassword);
}
if (!$account) {
    $_SESSION["LoginError"] = "Wrong email or password.";
    $_SESSION["LoginEmail"] = $userEmail;
    header("Location: ../View/catalogueLogin.php");
    exit;
}

startLogin($account);
if (isset($_POST["RememberMe"])) {
    $token = bin2hex(random_bytes(32));
    // Only the hash of the token is stored in the database.
    saveRememberToken($account["id"], hash("sha256", $token));
    setRememberCookie($token, time() + 86400 * 7);
} else {
    setRememberCookie("", time() - 3600);
}
header("Location: ../View/catalogueBooks.php");
exit;
